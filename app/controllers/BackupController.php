<?php

class BackupController extends Controller
{
    // Gera uma cópia de segurança completa do banco (estrutura + dados) para download
    function baixar()
    {
        $this->auth(['admin']);
        $this->post();
        $pdo = Database::pdo();
        $out = '-- Backup Integra Tech em ' . date('Y-m-d H:i:s') . "\nSET FOREIGN_KEY_CHECKS=0;\n";
        foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $t) {
            $out .=
                "\nDROP TABLE IF EXISTS `$t`;\n" .
                $pdo->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1] .
                ";\n";
            foreach ($pdo->query("SELECT * FROM `$t`") as $r) {
                $v = array_map(fn($x) => $x === null ? 'NULL' : $pdo->quote($x), $r);
                $out .= "INSERT INTO `$t` VALUES(" . implode(',', $v) . ");\n";
            }
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        Log::reg('Gerou backup do banco');
        header('Content-Type: application/sql; charset=utf-8');
        header(
            'Content-Disposition: attachment; filename=backup_integra_tech_' .
                date('Ymd_His') .
                '.sql',
        );
        echo $out;
    }
}
