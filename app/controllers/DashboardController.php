<?php

class DashboardController extends Controller
{
    function index()
    {
        $this->auth();
        $i = Atendimento::indicadores();
        $this->view('dashboard/index', compact('i'));
    }
}
