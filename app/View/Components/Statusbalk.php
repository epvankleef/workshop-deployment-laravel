<?php

namespace App\View\Components;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;
use PDOException;

// Laat zien welke versie draait, op welke server, en of de database werkt.
class Statusbalk extends Component
{
    public string $versie;

    public string $server;

    public string $php;

    public string $laravel;

    public bool $databaseOk = true;

    public ?string $hint = null;

    public function __construct()
    {
        $this->versie = config('app.version');
        $this->server = gethostname() ?: 'onbekend';
        $this->php = PHP_VERSION;
        $this->laravel = app()->version();

        try {
            // Controleert meteen of de tabel bestaat (is php artisan migrate gedraaid?)
            DB::table('scores')->exists();
        } catch (QueryException|PDOException $fout) {
            $this->databaseOk = false;
            $this->hint = $this->hint($fout);
        }
    }

    // Vertaalt de MySQL-foutcode naar een hint die studenten verder helpt
    private function hint(QueryException|PDOException $fout): string
    {
        $code = $fout->errorInfo[1] ?? $fout->getCode();

        return match ((int) $code) {
            1045 => 'gebruiker of wachtwoord klopt niet',
            1049 => 'database bestaat niet',
            1146 => 'tabel ontbreekt: is php artisan migrate gedraaid?',
            2002 => 'server niet bereikbaar',
            default => "foutcode {$code}",
        };
    }

    public function render()
    {
        return view('components.statusbalk');
    }
}
