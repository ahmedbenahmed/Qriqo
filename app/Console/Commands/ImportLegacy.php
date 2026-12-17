<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** One-off copy of all data from the previous ASP.NET/PostgreSQL database (connection "legacy"). Owner and admin passwords keep working. */
class ImportLegacy extends Command
{
    protected $signature = 'import:legacy {--force : Replace existing data in the target tables}';
    protected $description = 'Import restaurants, menus, tables, orders and accounts from the legacy PostgreSQL database';

    // legacy table => target table (parents first)
    private const MAP = [
        'Restaurants' => 'restaurants', 'Users' => 'users', 'AdminUsers' => 'admin_users', 'Categories' => 'categories',
        'MenuItems' => 'menu_items', 'Tables' => 'dining_tables', 'Orders' => 'orders', 'OrderLines' => 'order_lines',
        'Announcements' => 'announcements',
    ];
    private const COLS = ['TikTok' => 'tiktok', 'WhatsApp' => 'whatsapp', 'PasswordHash' => 'password'];

    public function handle(): int
    {
        if (DB::table('restaurants')->exists() && !$this->option('force')) {
            $this->error('Target already has restaurants. Re-run with --force to replace them.');
            return self::FAILURE;
        }
        Schema::disableForeignKeyConstraints();
        foreach (array_reverse(self::MAP) as $target) DB::table($target)->truncate();

        foreach (self::MAP as $legacy => $target) {
            $n = 0;
            foreach (DB::connection('legacy')->table($legacy)->orderBy('Id')->cursor() as $row) {
                $data = [];
                foreach ((array) $row as $col => $val) {
                    $key = self::COLS[$col] ?? Str::snake($col);
                    if (is_bool($val)) $val = (int) $val;
                    elseif ($key === 'status' && !is_numeric($val)) $val = ['New' => 0, 'Preparing' => 1, 'Ready' => 2, 'Done' => 3, 'Cancelled' => 4][$val] ?? 0;
                    elseif ($key === 'created_at' && $val !== null) $val = Carbon::parse($val)->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
                    elseif ($val !== null && str_ends_with($key, '_ends_at') || $key === 'ends_at') $val = $val ? substr((string) $val, 0, 10) : null;
                    $data[$key] = $val;
                }
                DB::table($target)->insert($data);
                $n++;
            }
            $this->line(str_pad($target, 16) . $n . ' rows');
        }
        Schema::enableForeignKeyConstraints();
        $this->info('Import finished.');
        return self::SUCCESS;
    }
}
