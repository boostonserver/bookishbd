@if(!empty($attachments) && is_array($attachments))
    <div class="mt-2 pt-2 border-top d-flex flex-wrap" style="gap: 8px;">
        @foreach($attachments as $att)
            @php
                $path = is_array($att) ? ($att['path'] ?? '') : (string) $att;
                $name = is_array($att) ? ($att['name'] ?? basename($path)) : basename($path);
                $mime = is_array($att) ? ($att['mime'] ?? '') : '';
                $size = is_array($att) ? (int) ($att['size'] ?? 0) : 0;
                $url = $path !== '' ? asset('storage/' . ltrim($path, '/')) : '#';
                $isImage = str_starts_with($mime, 'image/')
                    || preg_match('/\.(jpe?g|png|webp|gif)$/i', $name) === 1;
                $sizeLabel = $size > 0
                    ? ($size >= 1048576 ? number_format($size / 1048576, 1) . ' MB' : max(1, (int) round($size / 1024)) . ' KB')
                    : '';
            @endphp
            @if($path !== '')
                @if($isImage)
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                       class="d-inline-flex align-items-center border rounded p-1 bg-white text-decoration-none"
                       style="border-color: #e2e8f0 !important; gap: 8px;" title="{{ $name }}">
                        <img src="{{ $url }}" alt="{{ $name }}" style="width: 36px; height: 36px; object-fit: cover; border-radius: 4px;">
                        <span class="small text-dark pr-2">
                            {{ \Illuminate\Support\Str::limit($name, 26) }}
                            @if($sizeLabel)
                                <small class="text-muted d-block" style="font-size: 11px;">{{ $sizeLabel }}</small>
                            @endif
                        </span>
                    </a>
                @else
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-xs btn-outline-secondary d-inline-flex align-items-center"
                       style="gap: 6px; padding: 5px 10px;">
                        <i class="fas fa-paperclip"></i>
                        <span>{{ \Illuminate\Support\Str::limit($name, 30) }}</span>
                        @if($sizeLabel)
                            <small class="text-muted">({{ $sizeLabel }})</small>
                        @endif
                    </a>
                @endif
            @endif
        @endforeach
    </div>
@endif
