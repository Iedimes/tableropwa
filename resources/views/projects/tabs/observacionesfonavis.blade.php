<div class="muvh-table-wrap">
    <table class="table muvh-table">
        <thead>
            <tr>
                <th>Observación</th>
                <th style="text-align:center;">Expediente</th>
                <th style="text-align:center;">Fecha</th>
                <th style="text-align:center;">Usuario</th>
            </tr>
        </thead>
        <tbody>
            @forelse($observacionesfonavis as $obs)
                @php
                    $obsExpRaw = (string) $obs->SPDetNrExp;
                    $obsExpFmt = strlen($obsExpRaw) > 2 ? (substr($obsExpRaw, 0, -2) . '-' . substr($obsExpRaw, -2)) : $obsExpRaw;
                @endphp
                <tr>
                    <td>{{ $obs->SPDetConc }}</td>
                    <td style="text-align:center;">
                        @if($obs->SPDetNrExp != 0)
                            <a class="muvh-exp-badge"
                               href="{!! action('HomeController@showexp', ['id' => $project->SEOBId, 'NroExpS' => 'A', 'idexp' => $obs->SPDetNrExp, 'progid' => $progid, 'dptoid' => $dptoid, 'estadoid' => $estadoid, 'page' => $page, 'idtipo' => '1']) !!}">
                                {{ $obsExpFmt }}
                            </a>
                        @else
                            <span style="color:var(--muvh-text-muted);">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;" class="tabular-nums">
                        <span class="muvh-pill neutral">{{ date('d/m/Y', strtotime($obs->SPDetFec)) }}</span>
                    </td>
                    <td style="text-align:center;">
                        <span style="font-weight:600; color:var(--muvh-text-secondary);">{{ $obs->SPDetUsu }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="muvh-empty-state">
                            <i class="fa fa-commenting-o"></i>
                            <div style="font-weight:700; color:var(--muvh-text); margin-bottom:4px;">Sin observaciones Fonavis</div>
                            <div>No se registran observaciones en Fonavis para este proyecto.</div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
