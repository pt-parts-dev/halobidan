        <div class="siria-accepted-modal" data-accepted-modal hidden>
            <div class="siria-accepted-dialog" role="dialog" aria-modal="true" aria-label="Menu layanan setelah pendaftaran diterima">
                <div class="siria-accepted-head">
                    <div>
                        <div class="siria-accepted-title">Pendaftaran Diterima</div>
                        <div class="siria-accepted-subtitle">Pilih menu layanan untuk melanjutkan proses pasien.</div>
                    </div>
                    <button type="button" class="siria-accepted-close" data-accepted-close>Tutup</button>
                </div>
                <section class="siria-service-grid" aria-label="Menu layanan">
                    @foreach ($serviceCards as $service)
                        @php
                            $serviceAction = $service['action'] ?? null;
                        @endphp
                        @if ($service['available'] && $serviceAction === 'anc')
                            <button type="button" class="siria-service-card is-ready" data-open-anc-modal>
                                <span class="siria-service-card-head">
                                    <span>
                                        <span class="siria-service-code">{{ $service['code'] }}</span>
                                        <span class="siria-service-name">{{ $service['name'] }}</span>
                                    </span>
                                    <span class="siria-service-icon" aria-hidden="true">
                                        <i class="fas {{ $service['icon'] }}"></i>
                                    </span>
                                </span>
                                <span class="siria-service-chip">{{ $service['status'] }}</span>
                            </button>
                        @elseif ($service['available'] && $serviceAction === 'screening')
                            <button type="button" class="siria-service-card is-ready is-screening" data-open-screening-modal>
                                <span class="siria-service-card-head">
                                    <span>
                                        <span class="siria-service-code">{{ $service['code'] }}</span>
                                        <span class="siria-service-name">{{ $service['name'] }}</span>
                                    </span>
                                    <span class="siria-service-icon" aria-hidden="true">
                                        <i class="fas {{ $service['icon'] }}"></i>
                                    </span>
                                </span>
                                <span class="siria-service-chip">{{ $service['status'] }}</span>
                            </button>
                        @elseif ($service['available'] && $serviceAction === 'pregnancy')
                            <button type="button" class="siria-service-card is-ready is-pregnancy" data-open-pregnancy-modal>
                                <span class="siria-service-card-head">
                                    <span>
                                        <span class="siria-service-code">{{ $service['code'] }}</span>
                                        <span class="siria-service-name">{{ $service['name'] }}</span>
                                    </span>
                                    <span class="siria-service-icon" aria-hidden="true">
                                        <i class="fas {{ $service['icon'] }}"></i>
                                    </span>
                                </span>
                                <span class="siria-service-chip">{{ $service['status'] }}</span>
                            </button>
                        @else
                            <div class="siria-service-card is-coming">
                                <span class="siria-service-card-head">
                                    <span>
                                        <span class="siria-service-code">{{ $service['code'] }}</span>
                                        <span class="siria-service-name">{{ $service['name'] }}</span>
                                    </span>
                                    <span class="siria-service-icon" aria-hidden="true">
                                        <i class="fas {{ $service['icon'] }}"></i>
                                    </span>
                                </span>
                                <span class="siria-service-chip">{{ $service['status'] }}</span>
                            </div>
                        @endif
                    @endforeach
                </section>
            </div>
        </div>

