<div class="muvh-table-wrap">
    <table class="table muvh-table">
        <thead>
            <tr>
                <th style="text-align:center;">Días</th>
                <th style="text-align:center;">Línea</th>
                <th style="text-align:center;">Fecha</th>
                <th>Dependencia Origen</th>
                <th>Dependencia Destino</th>
                <th style="text-align:center;">Estado</th>
                <th style="text-align:center;">Fecha Recepción</th>
                <th style="text-align:center;">Recepcionado por</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            @if($historial && $historial->isNotEmpty())
                @php
                    $firstDate = new DateTime($historial->first()->DEFecDis);
                    $date = new DateTime($historial->first()->DEFecDis);
                @endphp

                @foreach($historial as $his)
                    @php
                        $now = new DateTime($his->DEFecDis);
                        $diffDays = (int) $date->diff($now)->format('%a');
                    @endphp
                    <tr>
                        <td style="text-align:center;" class="tabular-nums">
                            <span class="muvh-pill {{ $diffDays > 15 ? 'warning' : 'neutral' }}">{{ $diffDays }} d</span>
                        </td>
                        <td style="text-align:center;" class="tabular-nums">
                            <strong>{{ $his->DENroLin }}</strong>
                        </td>
                        <td style="text-align:center;" class="tabular-nums">
                            {{ date('d/m/Y', strtotime($his->DEFecDis)) }}
                        </td>
                        <td>{{ $his->DEUnOrHa ? ($his->deporigen->DepenDes ?? '') : '' }}</td>
                        <td>{{ $his->DEUnOrHa ? ($his->depdestino->DepenDes ?? '') : '' }}</td>
                        <td style="text-align:center;">
                            <span class="muvh-pill {{ $his->DEExpEst == 'P' ? 'warning' : 'success' }}">
                                {{ $his->DEExpEst }}
                            </span>
                        </td>
                        <td style="text-align:center;" class="tabular-nums">
                            @if ($his->DEExpEst != 'P' && $his->DEFecRcp)
                                {{ date('d/m/Y', strtotime($his->DEFecRcp)) }}
                            @else
                                <span style="color:var(--muvh-text-muted);">Pendiente</span>
                            @endif
                        </td>
                        <td style="text-align:center;">{{ $his->DERcpNam ?: '—' }}</td>
                        <td>{{ $his->DEExpAcc }}</td>
                    </tr>
                    @php
                        $date = new DateTime($his->DEFecDis);
                    @endphp
                @endforeach

                @php
                    $totalDays = $firstDate->diff(new DateTime())->format('%a');
                @endphp
                <tr style="background:#f8fafc;">
                    <td style="text-align:center;" class="tabular-nums">
                        <span class="muvh-pill blue">{{ $totalDays }} d</span>
                    </td>
                    <td colspan="8" style="font-weight:700; color:var(--muvh-text);">
                        Total de días transcurridos desde el primer movimiento
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="9">
                        <div class="muvh-empty-state">
                            <i class="fa fa-history"></i>
                            <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">Sin movimientos registrados</div>
                            <div>No hay historial disponible para este expediente.</div>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
