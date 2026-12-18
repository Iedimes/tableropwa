@extends('adminlte::page')

@section('content')
@php
    $proyNombre = mb_convert_encoding((string) $project->SEOBProy, 'UTF-8', 'ISO-8859-1');
    $satNombre  = mb_convert_encoding((string) $project->SEOBEmpr, 'UTF-8', 'ISO-8859-1');
    $expRaw     = trim((string) $project->SEOBNroExp);
    $hasExp     = $expRaw !== '' && $expRaw !== '0';
    $expFmt     = strlen($expRaw) > 2 ? (substr($expRaw, 0, -2) . '-' . substr($expRaw, -2)) : $expRaw;
    $deptoNom   = $project->DptoId ? ($project->departamento->DptoNom ?? '') : '';
    $distritoNom = $project->CiuId ? ($project->distrito->CiuNom ?? '') : '';
    $estadoNom  = $project->SEOBEst ? ($project->estado->name ?? $project->SEOBEst) : 'N/A';
    $avanceVal  = (float) $project->SEOBFisAva;
    $avanceClamped = max(0, min(100, $avanceVal));
    $avanceTone = $avanceVal >= 70 ? 'success' : ($avanceVal >= 41 ? 'warning' : 'danger');

    $backParams = [
        'progid'       => $progid,
        'dptoid'       => $dptoid,
        'estadoid'     => $estadoid,
        'page'         => $page,
        'idtipo'       => '1',
        'proyname'     => $proyname,
        'satname'      => $satname,
        'adminid'      => $adminid,
        'metaid'       => $metaid,
        'porcentajeid' => $porcentajeid,
    ];

    $obsCount = is_countable($observaciones) ? count($observaciones) : 0;
    $obsFonavisCount = ($project->SEOBPtoNro && is_countable($observacionesfonavis)) ? count($observacionesfonavis) : 0;
@endphp

<!-- Page Header -->
<div class="muvh-page-header">
    <div>
        <div class="muvh-breadcrumb">
            <a href="{!! action('HomeController@index', $backParams) !!}">
                <i class="fa fa-home"></i> Proyectos
            </a>
            <span class="muvh-breadcrumb-sep">/</span>
            <span>{{ mb_substr($proyNombre, 0, 60) }}</span>
        </div>
        <h1 class="muvh-page-title">{{ $proyNombre }}</h1>
        <p class="muvh-page-subtitle">
            <i class="fa fa-building-o"></i> {{ $satNombre }}
        </p>
    </div>

    <div class="muvh-header-actions">
        @if($hasExp)
            <a href="{!! action('HomeController@showexp', array_merge($backParams, ['id' => $project->SEOBId, 'NroExpS' => $project->SEOBNroExpS, 'idexp' => $project->SEOBNroExp])) !!}"
               class="muvh-btn muvh-btn-primary">
                <i class="fa fa-folder-open-o"></i>
                <span>Ver Expediente {{ $expFmt }}</span>
            </a>
        @endif
        <a href="{!! action('HomeController@index', $backParams) !!}" class="muvh-btn muvh-btn-secondary">
            <i class="fa fa-arrow-left"></i>
            <span>Volver</span>
        </a>
    </div>
</div>

<!-- Main 2-Column Detail Grid -->
<div class="muvh-detail-grid">
    <!-- Left: Metadata & Progress -->
    <div class="muvh-card" style="margin-bottom:0;">
        <div class="muvh-card-header">
            <h2 class="muvh-card-title">
                <i class="fa fa-info-circle"></i>
                <span>Ficha del Proyecto</span>
            </h2>
            <span class="muvh-pill {{ $avanceTone }} tabular-nums">
                Avance {{ number_format($avanceVal, 0, '.', '.') }}%
            </span>
        </div>
        <div class="muvh-card-body">
            <!-- Prominent Progress Bar -->
            <div style="margin-bottom:18px; padding:14px 16px; border-radius:10px; background:#f8fafc; border:1px solid var(--muvh-border);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <span style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.04em; color:var(--muvh-text-muted);">
                        Avance Físico de Obra
                    </span>
                    <strong class="tabular-nums" style="font-size:18px; color:var(--muvh-text);">
                        {{ number_format($avanceVal, 0, '.', '.') }}%
                    </strong>
                </div>
                <div class="muvh-progress-track" style="height:10px; margin-top:0;">
                    <div class="muvh-progress-fill {{ $avanceTone }}" style="width: {{ $avanceClamped }}%;"></div>
                </div>
            </div>

            <div class="muvh-meta-list">
                <div class="muvh-meta-item full">
                    <div class="muvh-meta-label"><i class="fa fa-building-o"></i> SAT / Empresa</div>
                    <div class="muvh-meta-value">{{ $satNombre }}</div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-map-o"></i> Departamento</div>
                    <div class="muvh-meta-value">{{ $deptoNom !== '' ? $deptoNom : '—' }}</div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-map-marker"></i> Distrito</div>
                    <div class="muvh-meta-value">{{ $distritoNom !== '' ? $distritoNom : '—' }}</div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-folder-o"></i> Expediente</div>
                    <div class="muvh-meta-value">
                        @if($hasExp)
                            <a class="muvh-exp-badge"
                               href="{!! action('HomeController@showexp', array_merge($backParams, ['id' => $project->SEOBId, 'NroExpS' => $project->SEOBNroExpS, 'idexp' => $project->SEOBNroExp])) !!}">
                                {{ $expFmt }}
                            </a>
                        @else
                            <span class="muvh-pill neutral">Sin expediente</span>
                        @endif
                    </div>
                </div>

                <div class="muvh-meta-item">
                    <div class="muvh-meta-label"><i class="fa fa-home"></i> Total Viviendas</div>
                    <div class="muvh-meta-value tabular-nums">{{ $project->SEOBViv }}</div>
                </div>

                <div class="muvh-meta-item full">
                    <div class="muvh-meta-label"><i class="fa fa-flag-o"></i> Estado</div>
                    <div class="muvh-meta-value">
                        <span class="muvh-pill blue">{{ $estadoNom }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Map Card -->
    <div class="muvh-card" style="margin-bottom:0; display:flex; flex-direction:column;">
        <div class="muvh-card-header">
            <h2 class="muvh-card-title">
                <i class="fa fa-map-marker"></i>
                <span>Ubicación Geográfica</span>
            </h2>
            <span class="muvh-pill neutral">Google Maps</span>
        </div>
        <div class="muvh-card-body" style="flex:1; display:flex; flex-direction:column;">
            <div class="muvh-map-box" style="flex:1; min-height:320px;">
                {!! Mapper::render() !!}
            </div>
        </div>
    </div>
</div>

<!-- Observaciones Tabs -->
<div class="muvh-card">
    <ul class="muvh-tabs">
        <li class="active">
            <a href="#activity" data-toggle="tab">
                <i class="fa fa-comments-o"></i>
                <span>Observaciones</span>
                <span class="muvh-tab-count tabular-nums">{{ $obsCount }}</span>
            </a>
        </li>
        <li>
            <a href="#timeline" data-toggle="tab">
                <i class="fa fa-commenting-o"></i>
                <span>Observaciones Fonavis</span>
                <span class="muvh-tab-count tabular-nums">{{ $obsFonavisCount }}</span>
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="active tab-pane" id="activity">
            @include('projects.tabs.observaciones')
        </div>
        <div class="tab-pane" id="timeline">
            @if($project->SEOBPtoNro)
                @include('projects.tabs.observacionesfonavis')
            @else
                <div class="muvh-empty-state">
                    <i class="fa fa-inbox"></i>
                    <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">Sin observaciones Fonavis</div>
                    <div>Este proyecto no posee número de seguimiento Fonavis asociado.</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
