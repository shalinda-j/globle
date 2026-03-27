<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\FooterLink;
use App\Models\MenuItem;
use App\Models\Service;
use Illuminate\Console\Command;

class FixUrls extends Command
{
    protected $signature = 'urls:fix';

    protected $description = 'Fix absolute URLs to relative URLs in the database';

    public function handle(): int
    {
        $this->info('Fixing URLs in the database...');

        // Fix Menu Items
        $menuItems = MenuItem::all();
        foreach ($menuItems as $item) {
            if ($item->url && str_starts_with($item->url, 'http://localhost/')) {
                $item->url = '/' . str_replace('http://localhost/', '', $item->url);
                $item->save();
                $this->line("Fixed menu item: {$item->label}");
            }
        }

        // Fix Footer Links
        $footerLinks = FooterLink::all();
        foreach ($footerLinks as $link) {
            if ($link->url && str_starts_with($link->url, 'http://localhost/')) {
                $link->url = '/' . str_replace('http://localhost/', '', $link->url);
                $link->save();
                $this->line("Fixed footer link: {$link->label}");
            }
        }

        // Fix Services
        $services = Service::all();
        foreach ($services as $service) {
            if ($service->link && str_starts_with($service->link, 'http://localhost/')) {
                $service->link = '/' . str_replace('http://localhost/', '', $service->link);
                $service->save();
                $this->line("Fixed service: {$service->title}");
            }
        }

        // Fix Countries (links JSON column)
        $countries = Country::all();
        foreach ($countries as $country) {
            if ($country->links) {
                $links = $country->links;
                $changed = false;
                foreach ($links as $key => $url) {
                    if (str_starts_with($url, 'http://localhost/')) {
                        $links[$key] = '/' . str_replace('http://localhost/', '', $url);
                        $changed = true;
                    }
                }
                if ($changed) {
                    $country->links = $links;
                    $country->save();
                    $this->line("Fixed country: {$country->name}");
                }
            }
        }

        $this->info('All URLs have been fixed!');

        return Command::SUCCESS;
    }
}