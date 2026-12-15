<div class="malaysia-map-wrapper">
    <div class="malaysia-map-canvas">
        <svg viewBox="0 0 905 305" class="malaysia-svg" role="img" aria-label="Malaysia High-Risk Autism Screening Map">
            <defs>
                <filter id="mapShadow" x="-10%" y="-10%" width="120%" height="120%">
                    <feDropShadow dx="0" dy="2" stdDeviation="2.5" flood-color="#0f172a" flood-opacity="0.14" />
                </filter>
                <filter id="redGlow" x="-40%" y="-40%" width="180%" height="180%">
                    <feGaussianBlur stdDeviation="2.5" result="blur" />
                    <feMerge>
                        <feMergeNode in="blur" />
                        <feMergeNode in="SourceGraphic" />
                    </feMerge>
                </filter>
            </defs>

            {{-- Clean Light Map Canvas Background --}}
            <rect x="0" y="0" width="905" height="305" rx="12" fill="#f8fafc" />

            {{-- Siluet Peta Malaysia Sebenar (Hijau bersih tanpa tulisan latar) --}}
            <g fill="#53a53a" stroke="#2f6e20" stroke-width="1.35" stroke-linejoin="round" filter="url(#mapShadow)">
                {{-- Pulau Langkawi --}}
                <path d="M 134 54 L 142 53 L 144 59 L 136 61 Z" />

                {{-- Pulau Pinang --}}
                <path d="M 152 93 L 156 93 L 157 100 L 152 101 Z" />

                {{-- Semenanjung Malaysia --}}
                <path d="M 151 43
                         L 160 44 L 172 53 L 187 73 L 210 79 L 220 70 L 229 62
                         L 238 72 L 245 81 L 265 99 L 276 122 L 276 144 L 272 161
                         L 277 174 L 277 200 L 292 217 L 306 245 L 307 261 L 289 257
                         L 279 265 L 257 241 L 242 233 L 231 227 L 213 214 L 197 194
                         L 191 180 L 179 159 L 169 144 L 167 119 L 160 96 L 159 78
                         L 156 66 L 150 55 Z" />

                {{-- Sarawak --}}
                <path d="M 512 232
                         L 537 247 L 561 254 L 569 229 L 575 203 L 605 198 L 641 187
                         L 665 160 L 677 129 L 692 146 L 715 121 L 722 135 L 733 114
                         L 740 139 L 736 167 L 700 206 L 670 249 L 609 270 L 544 279
                         L 516 256 Z" />

                {{-- Sabah --}}
                <path d="M 733 114
                         L 731 97 L 750 82 L 756 72 L 768 53 L 782 29 L 784 47
                         L 798 36 L 816 60 L 834 78 L 865 92 L 877 102 L 841 113
                         L 853 133 L 825 143 L 784 141 L 740 139 Z" />
            </g>

            {{-- Penanda Alert Merah High-Risk + Garis Penunjuk + Peratusan --}}
            @foreach ($malaysiaHighRisk['regions'] as $region)
                <g class="map-alert-node">
                    {{-- Garis Penunjuk dari Kotak ke Lokasi Negeri --}}
                    <line x1="{{ $region['line_x'] }}" y1="{{ $region['line_y'] }}"
                          x2="{{ $region['x'] }}" y2="{{ $region['y'] }}"
                          stroke="#dc2626" stroke-width="1.6" stroke-dasharray="3,2" />

                    {{-- Bulatan Alert Merah di Lokasi Negeri --}}
                    <circle cx="{{ $region['x'] }}" cy="{{ $region['y'] }}" r="14"
                            fill="rgba(220, 38, 38, 0.25)" class="pulse-ring" />
                    <circle cx="{{ $region['x'] }}" cy="{{ $region['y'] }}" r="7.5"
                            fill="#dc2626" stroke="#ffffff" stroke-width="2" filter="url(#redGlow)" />
                    <text x="{{ $region['x'] }}" y="{{ $region['y'] + 3.2 }}"
                          text-anchor="middle" fill="#ffffff" font-size="9.5" font-weight="800">!</text>

                    {{-- Kotak Label Alert Merah + Peratusan (%) --}}
                    <rect x="{{ $region['box_x'] }}" y="{{ $region['box_y'] }}"
                          width="124" height="34" rx="7"
                          fill="#991b1b" stroke="#fecaca" stroke-width="1.2" />
                    <text x="{{ $region['box_x'] + 9 }}" y="{{ $region['box_y'] + 14 }}"
                          fill="#ffffff" font-size="10.5" font-weight="700">
                        {{ $region['short'] }}
                    </text>
                    <text x="{{ $region['box_x'] + 9 }}" y="{{ $region['box_y'] + 27 }}"
                          fill="#fecaca" font-size="10" font-weight="700">
                        {{ $region['percentage'] }}% ({{ $region['cases'] }} cases)
                    </text>
                </g>
            @endforeach
        </svg>
    </div>

    {{-- Pecahan Alert High-Risk Mengikut Negeri --}}
    <div class="malaysia-alert-list">
        <div class="alert-list-head">
            <span class="red-dot"></span>
            <strong>High-Risk Alert Breakdown ({{ $malaysiaHighRisk['totalHighRisk'] }} Cases)</strong>
        </div>
        <div class="alert-state-grid">
            @foreach ($malaysiaHighRisk['regions'] as $region)
                <div class="alert-state-row">
                    <div>
                        <strong>{{ $region['state'] }}</strong>
                        <div class="alert-state-sub">{{ $region['severity'] }} • {{ $region['cases'] }} cases</div>
                    </div>
                    <span class="badge badge-danger">{{ $region['percentage'] }}%</span>
                </div>
            @endforeach
        </div>
    </div>
</div>