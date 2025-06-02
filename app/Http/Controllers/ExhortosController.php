<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;
use App\Models\RegistrarExhortoModel;

class ExhortosController
{

    public array $search;

    public function index()
    {
        return view('exhortos.index');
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

    public function setSearch(array $search)
    {
        $this->search = $search;
    }

    public function search()
    {
        $exhortos = RegistrarExhortoModel::with(
            [
                'fromEstado',
                'fromService',
                'toEstado',
                'toService',
                'archivos',
                'respuestas'
            ]
        );

        if (isset($this->search['type']) && $this->search['type'] !== '') {
            $exhortos->where('type', $this->search['type']);
        }

        if (isset($this->search['from']) && $this->search['from'] !== '') {
            $exhortos->where('from', $this->search['from']);
        }

        if (isset($this->search['to']) && $this->search['to'] !== '') {
            $exhortos->where('to', $this->search['to']);
        }

        if (isset($this->search['dateDesde']) && $this->search['dateDesde'] !== '') {
            $exhortos->whereDate('created_at', '>=', $this->search['dateDesde']);
        }

        if (isset($this->search['dateHasta']) && $this->search['dateHasta'] !== '') {
            $exhortos->whereDate('created_at', '<=', $this->search['dateHasta']);
        }

        if (isset($this->search['status']) && $this->search['status'] !== '') {
            $exhortos->where('response.success', $this->search['status']);
        }

        if (isset($this->search['exhortoOrigenId']) && $this->search['exhortoOrigenId'] !== '') {
            $exhortos->where('request.exhortoOrigenId', $this->search['exhortoOrigenId']);
        }

        if (isset($this->search['juzgadoOrigenNombre']) && $this->search['juzgadoOrigenNombre'] !== '') {
            $exhortos->where('request.juzgadoOrigenNombre', 'like', '%' . $this->search['juzgadoOrigenNombre'] . '%');
        }

        if (isset($this->search['numeroExpedienteOrigen']) && $this->search['numeroExpedienteOrigen'] !== '') {
            $exhortos->where('request.numeroExpedienteOrigen', 'like', '%' . $this->search['numeroExpedienteOrigen'] . '%');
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
