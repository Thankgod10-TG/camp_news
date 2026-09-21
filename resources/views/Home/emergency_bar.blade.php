@if(isset($latestEmergency) && $latestEmergency)
    <div id="emergencyBar" style="background:#C8102E;">

        <div style="display:flex;align-items:stretch;">

            <div style="background:#9B0C22;display:flex;align-items:center;gap:8px;padding:10px 18px;flex-shrink:0;">

                <i class="ti ti-alert-triangle" aria-hidden="true" style="font-size:18px;color:#FFB3B3;"></i>

                <span style="font-size:12px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:0.06em;">
                    Emergency
                </span>

            </div>

            <div style="flex:1;padding:10px 16px;display:flex;align-items:center;gap:12px;overflow:hidden;">

                <div id="emergText"
                    style="font-size:13px;color:#fff;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;flex:1;">

                    {{ $latestEmergency->title }}

                    @if(!empty($latestEmergency->body))
                        — {{ \Illuminate\Support\Str::limit(strip_tags($latestEmergency->body), 180) }}
                    @elseif(!empty($latestEmergency->content))
                        — {{ \Illuminate\Support\Str::limit(strip_tags($latestEmergency->content), 180) }}
                    @endif

                </div>

                <div style="font-size:11px;color:#FFB3B3;flex-shrink:0;">
                    Posted {{ $latestEmergency->created_at->format('g:i A') }}
                </div>

            </div>

            <a href="{{ route('announcement_details.show', $latestEmergency->slug) }}" style="background:rgba(255,255,255,0.2);
                      border:1px solid rgba(255,255,255,0.3);
                      border-radius:6px;
                      padding:4px 12px;
                      font-size:12px;
                      color:#fff;
                      text-decoration:none;
                      cursor:pointer;
                      flex-shrink:0;
                      margin:auto 0;">

                Full details

            </a>

            <button type="button" onclick="document.getElementById('emergencyBar').style.display='none'"
                aria-label="Dismiss" style="background:none;
                           border:none;
                           color:rgba(255,255,255,0.7);
                           font-size:22px;
                           cursor:pointer;
                           padding:0 16px;">

                ×

            </button>

        </div>

    </div>
@endif