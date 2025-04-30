<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;
use App\Models\RegistrarExhortoModel;

class ExhortosController
{
    public $type;
    public $from;
    public $to;
    public $dateDesde;
    public $dateHasta;
    public $status;
    public $exhortoOrigenId;
    public $juzgadoOrigenNombre;
    public $numeroExpedienteOrigen;

    public function __construct($type = '', $from = '', $to = '', $dateDesde = '', $dateHasta = '', $status = '', $exhortoOrigenId = '', $juzgadoOrigenNombre = '', $numeroExpedienteOrigen = '')
    {
        $this->type = $type;
        $this->from = $from;
        $this->to = $to;
        $this->dateDesde = $dateDesde;
        $this->dateHasta = $dateHasta;
        $this->status = $status;
        $this->exhortoOrigenId = $exhortoOrigenId;
        $this->juzgadoOrigenNombre = $juzgadoOrigenNombre;
        $this->numeroExpedienteOrigen = $numeroExpedienteOrigen;
    }

    public function index()
    {
        $totalRegistros = $this->totalRegistros();
        $totalRegistrosSuccess = $this->totalRegistrosSuccess();
        $totalRegistrosError = $this->totalRegistrosError();

        return view('exhortos.index', compact(
            'totalRegistros',
            'totalRegistrosSuccess',
            'totalRegistrosError',
        ));
    }

    public function show($id)
    {
        $exhorto = RegistrarExhortoModel::with([
            'fromEstado',
            'fromService',
            'toEstado',
            'toService',
            'archivos:id,registrar_exhorto_model_id,request,created_at', // Solo los campos necesarios
            'respuestas'
        ])->findOrFail($id);

        return view('exhortos.show', compact('exhorto'));
    }

    public function totalRegistros()
    {
        return RegistrarExhortoModel::count();
    }

    public function totalRegistrosSuccess()
    {
        return RegistrarExhortoModel::where('response.success', true)->count();
    }

    public function totalRegistrosError()
    {
        return RegistrarExhortoModel::where('response.success', false)->count();
    }

    public function exhortos()
    {
        $exhortos = RegistrarExhortoModel::with(['fromEstado', 'toService', 'archivos', 'respuestas']);

        if ($this->type) {
            $exhortos->where('type', $this->type);
        }

        if ($this->from) {
            $exhortos->where('from', $this->from);
        }

        if ($this->to) {
            $exhortos->where('to', $this->to);
        }

        if ($this->dateDesde) {
            $exhortos->whereDate('created_at', '>=', $this->dateDesde);
        }

        if ($this->dateHasta) {
            $exhortos->whereDate('created_at', '<=', $this->dateHasta);
        }

        if ($this->status !== '') {
            $exhortos->where('response.success', $this->status);
        }

        if ($this->exhortoOrigenId) {
            $exhortos->where('request.exhortoOrigenId', $this->exhortoOrigenId);
        }

        if ($this->juzgadoOrigenNombre) {
            $exhortos->where('request.juzgadoOrigenNombre', 'like', '%' . $this->juzgadoOrigenNombre . '%');
        }

        if ($this->numeroExpedienteOrigen) {
            $exhortos->where('request.numeroExpedienteOrigen', 'like', '%' . $this->numeroExpedienteOrigen . '%');
        }

        return $exhortos->paginate(10);
    }

    public function estados()
    {
        return EstadoModel::all();
    }

    public function servicios()
    {
        return ServiceModel::all();
    }
}
