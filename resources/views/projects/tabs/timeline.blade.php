@if($historial && $historial->isNotEmpty())
    <ul class="muvh-timeline">
        @foreach($historial as $his)
            <li class="muvh-timeline-item">
                <span class="muvh-timeline-dot"></span>
                <div class="muvh-timeline-card">
                    <div class="muvh-timeline-head">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                            <span class="muvh-pill blue tabular-nums">Línea #{{ $his->DENroLin }}</span>
                            <span class="muvh-pill neutral tabular-nums">
                                <i class="fa fa-calendar-o"></i> {{ date('d/m/Y', strtotime($his->DEFecDis)) }}
                            </span>
                            <span class="muvh-pill {{ $his->DEExpEst == 'P' ? 'warning' : 'success' }}">
                                Estado: {{ $his->DEExpEst }}
                            </span>
                        </div>
                        @if($his->DERcpNam)
                            <span style="font-size:12.5px; color:var(--muvh-text-muted);">
                                <i class="fa fa-user-o"></i> {{ $his->DERcpNam }}
                            </span>
                        @endif
                    </div>

                    <div style="font-size:13.5px; color:var(--muvh-text); margin-bottom:6px;">
                        <strong>{{ $his->DEUnOrHa ? ($his->deporigen->DepenDes ?? 'Origen') : 'Origen' }}</strong>
                        <i class="fa fa-long-arrow-right" style="margin:0 8px; color:var(--muvh-primary);"></i>
                        <strong>{{ $his->DEUnOrHa ? ($his->depdestino->DepenDes ?? 'Destino') : 'Destino' }}</strong>
                    </div>

                    @if(!empty(trim((string) $his->DEExpAcc)))
                        <div style="font-size:13px; color:var(--muvh-text-secondary); margin-top:4px;">
                            {{ $his->DEExpAcc }}
                        </div>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
@else
    <div class="muvh-empty-state">
        <i class="fa fa-clock-o"></i>
        <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">Sin eventos en la línea de tiempo</div>
        <div>No se registran movimientos para mostrar.</div>
    </div>
@endif
