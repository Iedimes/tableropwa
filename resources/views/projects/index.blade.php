@extends('adminlte::page')

@section('content')
@php
    $terrenosMap = [
        "A"   => "Compra de Terreno",
        "P"   => "Lote Propio",
        "M"   => "Municipal",
        "I"   => "Indert",
        "C"   => "Comunitario",
        "SNV" => "Senavitat",
        "G"   => "Gobernación",
        "S"   => "SAS (Lote Propio)",
        "SSA" => "SAS (Sin Autorización)",
        "F"   => "Falta Información",
        ""    => "Sin Definir",
    ];

    $activeFiltersCount = collect([
        $progid, $dptoid, $estadoid, $metaid, $proyname, $satname, $adminid, $porcentajeid
    ])->filter(fn ($v) => $v !== null && $v !== '')->count();

    $filterParams = [
        'progid'       => $progid,
        'dptoid'       => $dptoid,
        'estadoid'     => $estadoid,
        'page'         => $page,
        'idtipo'       => '1',
        'expnro'       => $expnro,
        'proyname'     => $proyname,
        'satname'      => $satname,
        'adminid'      => $adminid,
        'metaid'       => $metaid,
        'porcentajeid' => $porcentajeid,
    ];
@endphp

<!-- Page Header -->
<div class="muvh-page-header">
    <div>
        <div class="muvh-breadcrumb">
            <span><i class="fa fa-home"></i> Inicio</span>
            <span class="muvh-breadcrumb-sep">/</span>
            <span>Proyectos</span>
        </div>
        <h1 class="muvh-page-title">Tablero de Proyectos</h1>
        <p class="muvh-page-subtitle">Monitoreo de obras habitacionales, estado documental y avance físico.</p>
    </div>

    <div class="muvh-header-actions">
        @if($activeFiltersCount > 0)
            <a href="{{ url('/home') }}" class="muvh-btn muvh-btn-secondary">
                <i class="fa fa-eraser"></i>
                <span>Limpiar filtros ({{ $activeFiltersCount }})</span>
            </a>
        @endif
        <a href="{!! action('HomeController@downloadproject', $filterParams) !!}" class="muvh-btn muvh-btn-success">
            <i class="fa fa-file-excel-o"></i>
            <span>Exportar Excel</span>
        </a>
    </div>
</div>

<!-- Executive KPI Summary Cards -->
<div class="muvh-kpi-grid">
    <div class="muvh-kpi-card">
        <div>
            <div class="muvh-kpi-label">Total Proyectos</div>
            <div class="muvh-kpi-value tabular-nums">{{ number_format($projects->total(), 0, ',', '.') }}</div>
            <div class="muvh-kpi-meta">
                {{ $activeFiltersCount > 0 ? 'Según filtros aplicados' : 'Cartera completa registrada' }}
            </div>
        </div>
        <span class="muvh-kpi-icon blue">
            <i class="fa fa-briefcase"></i>
        </span>
    </div>

    <div class="muvh-kpi-card">
        <div>
            <div class="muvh-kpi-label">Total Viviendas</div>
            <div class="muvh-kpi-value tabular-nums">{{ number_format($totalViviendas ?? 0, 0, ',', '.') }}</div>
            <div class="muvh-kpi-meta">Soluciones habitacionales</div>
        </div>
        <span class="muvh-kpi-icon indigo">
            <i class="fa fa-home"></i>
        </span>
    </div>

    <div class="muvh-kpi-card">
        <div>
            <div class="muvh-kpi-label">Avance Promedio</div>
            <div class="muvh-kpi-value tabular-nums">{{ number_format($promedioAvance ?? 0, 1, ',', '.') }}%</div>
            <div class="muvh-kpi-meta">Ejecución física media</div>
        </div>
        <span class="muvh-kpi-icon amber">
            <i class="fa fa-tasks"></i>
        </span>
    </div>

    <div class="muvh-kpi-card">
        <div>
            <div class="muvh-kpi-label">Obras Avanzadas (≥ 70%)</div>
            <div class="muvh-kpi-value tabular-nums">{{ number_format($proyectosAvanzados ?? 0, 0, ',', '.') }}</div>
            <div class="muvh-kpi-meta">En tramo final de ejecución</div>
        </div>
        <span class="muvh-kpi-icon emerald">
            <i class="fa fa-check-circle"></i>
        </span>
    </div>
</div>

<!-- Filter Panel -->
<div class="muvh-card">
    <div class="muvh-card-header">
        <h2 class="muvh-card-title">
            <i class="fa fa-sliders"></i>
            <span>Filtros de búsqueda</span>
            @if($activeFiltersCount > 0)
                <span class="muvh-pill blue">{{ $activeFiltersCount }} activo{{ $activeFiltersCount > 1 ? 's' : '' }}</span>
            @endif
        </h2>
    </div>
    <div class="muvh-card-body">
        <form action="/filtros" method="post">
            @csrf
            <div class="muvh-filter-grid">
                <div class="muvh-field">
                    <label for="user_id">Programa</label>
                    <select class="form-control" name="progid" id="user_id">
                        <option value="">Todos los programas</option>
                        @foreach($programas as $us)
                            <option value="{{ $us->value }}" @if($progid == $us->value) selected @endif>
                                {{ $us->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="muvh-field">
                    <label for="dptoid">Departamento</label>
                    <select class="form-control" name="dptoid" id="dptoid">
                        <option value="">Todos los departamentos</option>
                        @foreach($departamentos as $dpt)
                            <option value="{{ $dpt->DptoId }}" @if($dptoid == $dpt->DptoId) selected @endif>
                                {{ $dpt->DptoNom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="muvh-field">
                    <label for="estadoid">Estado</label>
                    <select class="form-control" name="estadoid" id="estadoid">
                        <option value="">Todos los estados</option>
                        @foreach($estados as $est)
                            <option value="{{ $est->value }}" @if($estadoid == $est->value) selected @endif>
                                {{ $est->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="muvh-field">
                    <label for="metaid">Meta</label>
                    <select class="form-control" name="metaid" id="metaid">
                        <option value="">Todas las metas</option>
                        @foreach($metas as $met)
                            <option value="{{ $met->value }}" @if($metaid == $met->value) selected @endif>
                                {{ $met->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="muvh-field">
                    <label for="proyname">Proyecto</label>
                    <input type="text" class="form-control" id="proyname" name="proyname"
                           value="{{ $proyname }}" placeholder="Buscar por nombre de proyecto...">
                </div>

                <div class="muvh-field">
                    <label for="satname">SAT / Empresa</label>
                    <input type="text" class="form-control" id="satname" name="satname"
                           value="{{ $satname }}" placeholder="Buscar por SAT o empresa...">
                </div>

                <div class="muvh-field">
                    <label for="adminid">Administración</label>
                    <select class="form-control" name="adminid" id="adminid">
                        <option value="">Todas las administraciones</option>
                        @foreach($administracion as $adm)
                            <option value="{{ $adm->value }}" @if($adminid == $adm->value) selected @endif>
                                {{ $adm->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="muvh-field">
                    <label for="porcentajeid">Rango de Avance %</label>
                    <select class="form-control" name="porcentajeid" id="porcentajeid">
                        <option value="">Cualquier avance</option>
                        <option value="1" {{ old('porcentajeid', $porcentajeid ?? '') == '1' ? 'selected' : '' }}>0% – 25%</option>
                        <option value="2" {{ old('porcentajeid', $porcentajeid ?? '') == '2' ? 'selected' : '' }}>26% – 50%</option>
                        <option value="3" {{ old('porcentajeid', $porcentajeid ?? '') == '3' ? 'selected' : '' }}>51% – 75%</option>
                        <option value="4" {{ old('porcentajeid', $porcentajeid ?? '') == '4' ? 'selected' : '' }}>76% – 100%</option>
                    </select>
                </div>
            </div>

            <div class="muvh-filter-actions">
                <div style="font-size:12.5px; color:var(--muvh-text-muted);">
                    <i class="fa fa-info-circle"></i>
                    Combiná uno o varios criterios para filtrar la tabla y la exportación a Excel.
                </div>
                <div style="display:flex; gap:10px;">
                    @if($activeFiltersCount > 0)
                        <a href="{{ url('/home') }}" class="muvh-btn muvh-btn-secondary">
                            <i class="fa fa-undo"></i>
                            <span>Restablecer</span>
                        </a>
                    @endif
                    <button type="submit" class="muvh-btn muvh-btn-primary">
                        <i class="fa fa-search"></i>
                        <span>Buscar</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table Card -->
<div class="muvh-card">
    <div class="muvh-card-header">
        <h2 class="muvh-card-title">
            <i class="fa fa-table"></i>
            <span>Listado de Proyectos</span>
        </h2>
        <span class="muvh-pill neutral tabular-nums">
            {{ number_format($projects->total(), 0, ',', '.') }} resultados
        </span>
    </div>

    <div class="muvh-table-wrap">
        <table class="table muvh-table">
            <thead>
                <tr>
                    <th style="text-align:center;">Exp.</th>
                    <th>Proyecto / SAT</th>
                    <th style="text-align:center;" title="Evaluación Ambiental">AMB</th>
                    <th style="text-align:center;" title="Informe Social">SOC</th>
                    <th style="text-align:center;" title="Evaluación Técnica">TEC</th>
                    <th style="text-align:center;">Viviendas</th>
                    <th>Terreno</th>
                    <th>Ubicación</th>
                    <th style="text-align:center;">Estado</th>
                    <th>Avance Físico</th>
                    <th style="text-align:center;">Ficha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    @php
                        $proyNombre = mb_convert_encoding((string) $project->SEOBProy, 'UTF-8', 'ISO-8859-1');
                        $satNombre  = mb_convert_encoding((string) $project->SEOBEmpr, 'UTF-8', 'ISO-8859-1');
                        $expRaw     = trim((string) $project->SEOBNroExp);
                        $hasExp     = $expRaw !== '' && $expRaw !== '0';
                        $expFmt     = strlen($expRaw) > 2 ? (substr($expRaw, 0, -2) . '-' . substr($expRaw, -2)) : $expRaw;
                        $terrenoKey = rtrim((string) $project->SEOBTerr);
                        $terrenoNom = $terrenosMap[$terrenoKey] ?? ($terrenoKey !== '' ? $terrenoKey : 'Sin Definir');
                        $distritoNom = $project->CiuId ? ($project->distrito->CiuNom ?? '') : '';
                        $deptoNom    = $project->DptoId ? ($project->departamento->DptoNom ?? '') : '';
                        $estadoNom   = $project->SEOBEst ? ($project->estado->name ?? $project->SEOBEst) : 'N/A';
                        $avanceVal   = (float) $project->SEOBFisAva;
                        $avanceClamped = max(0, min(100, $avanceVal));
                        $avanceTone  = $avanceVal >= 70 ? 'success' : ($avanceVal >= 41 ? 'warning' : 'danger');
                    @endphp
                    <tr>
                        <td style="text-align:center;">
                            @if($hasExp)
                                <a class="muvh-exp-badge"
                                   title="Ver historial del expediente {{ $expFmt }}"
                                   href="{!! action('HomeController@showexp', array_merge($filterParams, ['id' => $project->SEOBId, 'NroExpS' => $project->SEOBNroExpS, 'idexp' => $project->SEOBNroExp])) !!}">
                                    <i class="fa fa-folder-open-o"></i>
                                    <span>{{ $expFmt }}</span>
                                </a>
                            @else
                                <span class="muvh-pill neutral" title="Proyecto sin número de expediente">Sin exp.</span>
                            @endif
                        </td>
                        <td style="min-width:240px;">
                            <a class="muvh-project-link"
                               title="Ver ficha completa del proyecto"
                               href="{!! action('HomeController@show', array_merge($filterParams, ['id' => $project->SEOBId])) !!}">
                                {{ $proyNombre }}
                            </a>
                            <span class="muvh-project-sub">
                                <i class="fa fa-building-o"></i> {{ $satNombre }}
                            </span>
                        </td>
                        <td style="text-align:center;">
                            <span class="muvh-check-dot {{ $project->SEOBVTA == 'S' ? 'ok' : 'warn' }}"
                                  title="{{ $project->SEOBVTA == 'S' ? 'Ambiental: Aprobado' : 'Ambiental: Pendiente' }}">
                                <i class="fa {{ $project->SEOBVTA == 'S' ? 'fa-check' : 'fa-exclamation' }}"></i>
                            </span>
                        </td>
                        <td style="text-align:center;">
                            <span class="muvh-check-dot {{ $project->SEOBInfS == 'S' ? 'ok' : 'warn' }}"
                                  title="{{ $project->SEOBInfS == 'S' ? 'Social: Aprobado' : 'Social: Pendiente' }}">
                                <i class="fa {{ $project->SEOBInfS == 'S' ? 'fa-check' : 'fa-exclamation' }}"></i>
                            </span>
                        </td>
                        <td style="text-align:center;">
                            <span class="muvh-check-dot {{ $project->SEOBEvTe == 'S' ? 'ok' : 'warn' }}"
                                  title="{{ $project->SEOBEvTe == 'S' ? 'Técnico: Aprobado' : 'Técnico: Pendiente' }}">
                                <i class="fa {{ $project->SEOBEvTe == 'S' ? 'fa-check' : 'fa-exclamation' }}"></i>
                            </span>
                        </td>
                        <td style="text-align:center;">
                            <span class="muvh-pill blue tabular-nums">
                                <i class="fa fa-home"></i> {{ $project->SEOBViv }}
                            </span>
                        </td>
                        <td>
                            <span class="muvh-pill neutral">{{ $terrenoNom }}</span>
                        </td>
                        <td style="min-width:150px;">
                            <div style="font-weight:600; color:var(--muvh-text);">{{ $distritoNom !== '' ? $distritoNom : '—' }}</div>
                            <div style="font-size:12px; color:var(--muvh-text-muted);">{{ $deptoNom }}</div>
                        </td>
                        <td style="text-align:center;">
                            <span class="muvh-pill neutral">{{ $estadoNom }}</span>
                        </td>
                        <td class="muvh-progress-cell">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                                <span class="muvh-pill {{ $avanceTone }} tabular-nums">
                                    {{ number_format($avanceVal, 0, '.', '.') }}%
                                </span>
                            </div>
                            <div class="muvh-progress-track">
                                <div class="muvh-progress-fill {{ $avanceTone }}" style="width: {{ $avanceClamped }}%;"></div>
                            </div>
                        </td>
                        <td style="text-align:center;">
                            <a class="muvh-btn muvh-btn-secondary" style="padding:5px 10px; font-size:12px;"
                               href="{!! action('HomeController@show', array_merge($filterParams, ['id' => $project->SEOBId])) !!}">
                                <i class="fa fa-eye"></i>
                                <span>Ver</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11">
                            <div class="muvh-empty-state">
                                <i class="fa fa-search"></i>
                                <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">No se encontraron proyectos</div>
                                <div>Probá ajustando o limpiando los filtros de búsqueda.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="muvh-table-footer">
        <div class="muvh-pagination-info tabular-nums">
            @if($projects->total() > 0)
                Mostrando <strong>{{ $projects->firstItem() }}</strong> a <strong>{{ $projects->lastItem() }}</strong> de <strong>{{ number_format($projects->total(), 0, ',', '.') }}</strong> proyectos
            @else
                Sin registros para mostrar
            @endif
        </div>
        <div>
            {{ $projects->appends(request()->except('_token'))->links() }}
        </div>
    </div>
</div>
@endsection

@section('javascript')
@stop
