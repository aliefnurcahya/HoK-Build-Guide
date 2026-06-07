<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ScrapeHokData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hok:scrape {--limit= : Limit the number of heroes to scrape for testing} {--force : Force download and ignore cache}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape Honor of Kings hero build data from hokbuild.com';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Honor of Kings Data Scraper...');

        // 1. Fetch Sitemap to get all hero URLs
        $sitemapUrl = 'https://hokbuild.com/post-sitemap.xml';
        $this->info("Fetching sitemap from {$sitemapUrl}...");
        
        $sitemapResponse = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
        ])->get($sitemapUrl);

        if ($sitemapResponse->failed()) {
            $this->error('Failed to fetch sitemap!');
            return 1;
        }

        $sitemapContent = $sitemapResponse->body();
        preg_match_all('/<loc>(https:\/\/hokbuild\.com\/hero\/[^\/]+)\/<\/loc>/', $sitemapContent, $urlMatches);
        
        $heroUrls = array_unique($urlMatches[1]);
        $totalFound = count($heroUrls);
        $this->info("Found {$totalFound} hero pages in sitemap.");

        if (empty($heroUrls)) {
            $this->error('No hero URLs found in sitemap!');
            return 1;
        }

        // Apply limit if specified
        $limit = $this->option('limit');
        if ($limit && is_numeric($limit)) {
            $heroUrls = array_slice($heroUrls, 0, (int) $limit);
            $this->warn("Limit applied: scraping only " . count($heroUrls) . " heroes.");
        }

        // Prepare cache folder
        $cacheDir = storage_path('app/scrape_cache');
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        $scrapedData = [];
        $itemsCollection = [];
        $arcanasCollection = [];
        $spellsCollection = [];

        $bar = $this->output->createProgressBar(count($heroUrls));
        $bar->start();

        foreach ($heroUrls as $index => $url) {
            $slug = basename(parse_url($url, PHP_URL_PATH));
            $cacheFile = "{$cacheDir}/{$slug}.html";
            
            $html = '';
            if (file_exists($cacheFile) && !$this->option('force')) {
                $html = file_get_contents($cacheFile);
            } else {
                // Download and cache
                usleep(150000); // 150ms polite delay
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
                ])->get($url);

                if ($response->successful()) {
                    $html = $response->body();
                    file_put_contents($cacheFile, $html);
                } else {
                    $this->error("\nFailed to download: {$url}");
                    $bar->advance();
                    continue;
                }
            }

            // Parse Hero HTML
            try {
                $parsed = $this->parseHeroPage($html, $slug);
                if ($parsed) {
                    $scrapedData[$slug] = $parsed;

                    // Collect items
                    foreach ($parsed['items'] as $item) {
                        $itemsCollection[$item['slug']] = [
                            'name' => $item['name'],
                            'slug' => $item['slug'],
                            'icon' => $item['icon'],
                            'category' => $item['category'] ?? 'Attack'
                        ];
                    }

                    // Collect arcanas
                    foreach ($parsed['arcanas'] as $arcana) {
                        $arcanasCollection[$arcana['slug']] = [
                            'name' => $arcana['name'],
                            'slug' => $arcana['slug'],
                            'icon' => $arcana['icon'],
                            'tier' => '3'
                        ];
                    }

                    // Collect spells
                    foreach ($parsed['spells'] as $spell) {
                        $spellsCollection[Str::slug($spell['name'])] = [
                            'name' => $spell['name'],
                            'icon' => $spell['icon']
                        ];
                    }
                }
            } catch (\Exception $e) {
                $this->error("\nError parsing {$slug}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nParsing completed.");

        // Save structured data to json
        $finalOutput = [
            'heroes' => $scrapedData,
            'items' => array_values($itemsCollection),
            'arcanas' => array_values($arcanasCollection),
            'spells' => array_values($spellsCollection),
        ];

        Storage::disk('local')->put('hok_data.json', json_encode($finalOutput, JSON_PRETTY_PRINT));
        $this->info("Scraped data saved to storage/app/hok_data.json");
        $this->info("Total scraped heroes: " . count($scrapedData));
        $this->info("Total unique items: " . count($itemsCollection));
        $this->info("Total unique arcanas: " . count($arcanasCollection));
        $this->info("Total unique spells: " . count($spellsCollection));

        return 0;
    }

    /**
     * Parse Hero HTML Page
     */
    private function parseHeroPage($html, $slug)
    {
        // 1. Hero Name
        $name = null;
        if (preg_match('/<h1[^>]*>(.*?) Honor of Kings Build<\/h1>/', $html, $m)) {
            $name = trim(strip_tags($m[1]));
        } else if (preg_match('/<h1 class="entry-title">(.*?)<\/h1>/', $html, $m)) {
            $name = trim(strip_tags($m[1]));
            $name = str_replace(' Honor of Kings Build', '', $name);
        } else {
            $name = ucwords(str_replace('-', ' ', $slug));
        }

        // 2. Hero Icon
        $heroIcon = null;
        if (preg_match('/<div class="wp-block-image[^"]*is-style-rounded[^"]*">.*?<img[^>]+src="([^"]+)"[^>]*>/s', $html, $m)) {
            $heroIcon = $m[1];
        } else if (preg_match('/<figure class="[^"]*size-full[^"]*"><img[^>]+src="([^"]+)" alt="' . preg_quote($name, '/') . '"/i', $html, $m)) {
            $heroIcon = $m[1];
        } else if (preg_match('/<img[^>]+src="([^"]+)"[^>]+class="[^"]*wp-image-\d+[^"]*" alt="' . preg_quote($name, '/') . '"/i', $html, $m)) {
            $heroIcon = $m[1];
        } else if (preg_match('/wp-content\/uploads\/\d+\/\d+\/' . preg_quote($slug, '/') . '\.(png|jpg|jpeg)/i', $html, $m)) {
            // fallback search for slug-named image
            preg_match('/<img[^>]+src="([^"]+' . preg_quote($slug, '/') . '\.(png|jpg|jpeg))"/i', $html, $m2);
            $heroIcon = $m2[1] ?? null;
        }

        // 3. Metadata (Tier, Type/Role, Lane, Win Rate, Pick Rate, Ban Rate)
        $tier = 'A';
        if (preg_match('/Tier:\s*([SABCD\+]+)/i', $html, $m)) {
            $tier = trim($m[1]);
        }

        $role = 'Fighter';
        if (preg_match('/Type:\s*([A-Za-z\s]+)/i', $html, $m)) {
            $role = trim(strip_tags($m[1]));
        }
        // Normalize role to Laravel Enums
        $roleMap = [
            'tank' => 'Tank', 'fighter' => 'Fighter', 'assassin' => 'Assassin', 
            'mage' => 'Mage', 'marksman' => 'Marksman', 'support' => 'Support'
        ];
        $role = $roleMap[strtolower($role)] ?? 'Fighter';

        $lane = 'Clashlane';
        if (preg_match('/Lane:\s*([^<|\n\|]+)/i', $html, $m)) {
            $laneText = strtolower(trim(strip_tags($m[1])));
            if (strpos($laneText, 'farm') !== false) {
                $lane = 'Farmlane';
            } elseif (strpos($laneText, 'clash') !== false) {
                $lane = 'Clashlane';
            } elseif (strpos($laneText, 'mid') !== false) {
                $lane = 'Midlane';
            } elseif (strpos($laneText, 'jungle') !== false) {
                $lane = 'Jungle';
            } elseif (strpos($laneText, 'roam') !== false || strpos($laneText, 'support') !== false) {
                $lane = 'Roaming';
            } else {
                $lane = ucwords(trim(strip_tags($m[1])));
            }
        }

        $winRate = 50.0;
        $pickRate = 1.0;
        $banRate = 0.5;
        if (preg_match('/Win Rate:\s*([0-9\.]+)%\s*\|\s*Pick Rate:\s*([0-9\.]+)%\s*\|\s*Ban Rate:\s*([0-9\.]+)%/i', $html, $m)) {
            $winRate = (float) $m[1];
            $pickRate = (float) $m[2];
            $banRate = (float) $m[3];
        }

        // 4. Intro/Lore Description
        $lore = '';
        if (preg_match('/<div class="entry-content">.*?<p[^>]*>(.*?)<\/p>/s', $html, $m)) {
            $lore = trim(strip_tags($m[1]));
        }

        // 5. Galleries parsing (Spells, Arcanas, Items, Teams, Counters)
        $spells = [];
        $arcanas = [];
        $items = [];
        $startingItems = [];
        $coreItems = [];
        $boots = [];
        $teammates = [];
        $counters = [];

        $parts = explode("<div id='gallery-", $html);
        foreach ($parts as $idx => $part) {
            if ($idx === 0) continue;
            
            $galleryNum = substr($part, 0, 1);
            $prevPart = $parts[$idx - 1];
            $cleanPrev = strip_tags($prevPart);
            $contextText = substr($cleanPrev, -200);

            // Extract figcaptions/images in this gallery
            preg_match_all('/<figure[^>]*>.*?<img[^>]+src="([^"]+)"[^>]+alt="([^"]+)"[^>]*>.*?<figcaption[^>]*>(.*?)<\/figcaption>/s', $part, $figMatches, PREG_SET_ORDER);

            $galleryItems = [];
            foreach ($figMatches as $fig) {
                $imgUrl = $fig[1];
                $altName = trim($fig[2]);
                $capName = trim(strip_tags($fig[3]));
                $itemName = $capName ?: $altName;

                $galleryItems[] = [
                    'name' => $itemName,
                    'slug' => Str::slug($itemName),
                    'icon' => $imgUrl
                ];
            }

            // Determine gallery type based on preceding context
            if (stripos($contextText, 'Summoner Abilities') !== false || stripos($contextText, 'Summoner Ability') !== false || stripos($contextText, 'Summoner Spell') !== false) {
                $spells = $galleryItems;
            } elseif (stripos($contextText, 'Arcana') !== false) {
                $arcanas = $galleryItems;
            } elseif (stripos($contextText, 'Starting Item') !== false) {
                foreach ($galleryItems as $gi) {
                    $gi['category'] = 'Attack'; // mapped dynamically later
                    $startingItems[] = $gi;
                    $items[] = $gi;
                }
            } elseif (stripos($contextText, 'Core Items') !== false) {
                foreach ($galleryItems as $gi) {
                    $coreItems[] = $gi;
                    $items[] = $gi;
                }
            } elseif (stripos($contextText, 'Boots') !== false) {
                foreach ($galleryItems as $gi) {
                    $gi['category'] = 'Movement';
                    $boots[] = $gi;
                    $items[] = $gi;
                }
            } elseif (stripos($contextText, 'Final Build') !== false) {
                foreach ($galleryItems as $gi) {
                    $items[] = $gi;
                }
            } elseif (stripos($contextText, 'Spare items') !== false) {
                foreach ($galleryItems as $gi) {
                    $items[] = $gi;
                }
            } elseif (stripos($contextText, 'Team') !== false || stripos($contextText, 'Synergy') !== false) {
                $teammates = $galleryItems;
            } elseif (stripos($contextText, 'Counter') !== false) {
                $counters = $galleryItems;
            }
        }

        // Determine Final Build items in order (deduplicated)
        // Let's grab the final build explicitly from the "Final Build" section
        $finalBuildSlugs = [];
        $finalBuildItems = [];
        
        // Let's parse Final Build items explicitly
        foreach ($parts as $idx => $part) {
            if ($idx === 0) continue;
            $prevPart = $parts[$idx - 1];
            $cleanPrev = strip_tags($prevPart);
            $contextText = substr($cleanPrev, -200);
            
            if (stripos($contextText, 'Final Build') !== false) {
                preg_match_all('/<figure[^>]*>.*?<img[^>]+src="([^"]+)"[^>]+alt="([^"]+)"[^>]*>.*?<figcaption[^>]*>(.*?)<\/figcaption>/s', $part, $figMatches, PREG_SET_ORDER);
                foreach ($figMatches as $fig) {
                    $imgUrl = $fig[1];
                    $altName = trim($fig[2]);
                    $capName = trim(strip_tags($fig[3]));
                    $itemName = $capName ?: $altName;
                    
                    $finalBuildItems[] = [
                        'name' => $itemName,
                        'slug' => Str::slug($itemName),
                        'icon' => $imgUrl
                    ];
                }
            }
        }

        // 6. Skill Level Ups Table
        $skillOrder = array_fill(0, 15, 'S1'); // fallback
        if (preg_match('/<figure class="wp-block-table">.*?<table>(.*?)<\/table>/s', $html, $m)) {
            $tableHtml = $m[1];
            preg_match_all('/<tr>(.*?)<\/tr>/s', $tableHtml, $rowMatches);
            
            $rows = $rowMatches[1];
            $skillsData = [];
            
            foreach ($rows as $rIdx => $row) {
                if ($rIdx === 0) continue; // header row (level 1 to 15)
                
                preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $row, $cellMatches);
                $cells = $cellMatches[1];
                if (count($cells) < 16) continue;
                
                $imgCell = $cells[0];
                $skillName = 'S' . $rIdx;
                if (preg_match('/alt="([^"]+)"/', $imgCell, $imgM)) {
                    $skillName = trim($imgM[1]);
                }
                
                $levelMarks = [];
                for ($col = 1; $col <= 15; $col++) {
                    $cellVal = strtolower(trim(strip_tags($cells[$col])));
                    if ($cellVal === 'x') {
                        $levelMarks[] = $col; // Level is 1-indexed (col matches 1 to 15)
                    }
                }
                $skillsData[] = [
                    'name' => $skillName,
                    'levels' => $levelMarks
                ];
            }

            // We construct the 1-15 level sequence
            // Usually, Row 1 is S1, Row 2 is S2, Row 3 is ULT (Skill 3)
            $rowMapping = ['S1', 'S2', 'ULT'];
            for ($lvl = 1; $lvl <= 15; $lvl++) {
                foreach ($skillsData as $sIdx => $sd) {
                    if (in_array($lvl, $sd['levels'])) {
                        $skillCode = $rowMapping[$sIdx] ?? 'S1';
                        $skillOrder[$lvl - 1] = $skillCode;
                        break;
                    }
                }
            }
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'image' => $heroIcon,
            'tier' => $tier,
            'role' => $role,
            'lane' => $lane,
            'win_rate' => $winRate,
            'pick_rate' => $pickRate,
            'ban_rate' => $banRate,
            'lore' => $lore,
            'spells' => $spells,
            'arcanas' => $arcanas,
            'items' => $items,
            'final_build' => $finalBuildItems,
            'skill_order' => $skillOrder,
            'teammates' => $teammates,
            'counters' => $counters,
        ];
    }
}
