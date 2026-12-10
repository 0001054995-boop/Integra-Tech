<?php

class AgendaController extends Controller
{
    function index()
    {
        $this->auth();
        $lista = Atendimento::pendentes();
        $encs = Encaminhamento::pendentes();
        $this->view('agenda/index', compact('lista', 'encs'));
    }
}
