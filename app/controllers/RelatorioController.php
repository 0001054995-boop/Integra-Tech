<?php

class RelatorioController extends Controller
{
    private function dados()
    {
        $f = [$_GET['ini'] ?? '', $_GET['fim'] ?? '', $_GET['cat'] ?? ''];
        return [$f, Atendimento::filtrar(...$f)];
    }

    function index()
    {
        $this->auth(Usuario::RELATORIOS);
        [$f, $lista] = $this->dados();
        $this->view('relatorio/index', compact('f', 'lista'));
    }

    function csv()
    {
        $this->auth(Usuario::RELATORIOS);
        ini_set('display_errors', '0'); // avisos do PHP não podem entrar no arquivo CSV
        [$f, $lista] = $this->dados();
        Log::reg('Exportou relatório CSV');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=relatorio_integra_tech.csv');
        echo "\xEF\xBB\xBF";
        $o = fopen('php://output', 'w');
        fputcsv($o, ['Data', 'Categorias', 'Etapa', 'Status', 'Urgente', 'Retorno'], ';', '"', '');
        foreach ($lista as $l) {
            fputcsv(
                $o,
                [
                    dt($l['data_atendimento']),
                    str_replace(' | ', ', ', (string) $l['categorias']),
                    Atendimento::ETAPAS[$l['etapa']],
                    $l['status'],
                    $l['urgente'] ? 'Sim' : 'Não',
                    dt($l['retorno']),
                ],
                ';',
                '"',
                '',
            );
        }
        fclose($o);
    }
}
