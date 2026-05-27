<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportSQL extends Command {
    protected $signature = 'import:sql';
    protected $description = 'Importe un fichier SQL dans la base de données';

    /**
     * Execute the console command.
     */
    public function handle() {
        $path = database_path('inserts.sql');
        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $mysqlPath = 'D:\xampp\mysql\bin\mysql.exe'; // Mets ici ton chemin exact
        $command = "\"{$mysqlPath}\" -h {$host} -u {$user} -p\"{$pass}\" {$db} < \"{$path}\"";


        exec($command, $output, $return);

        if ($return === 0) {
            $this->info('Fichier SQL importé avec succès.');
        } else {
            $this->error('Erreur lors de l’importation.');
        }
    }
}
