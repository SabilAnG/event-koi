<div x-data="{ flash: null }"
     @flash.window="flash = $event.detail.message; setTimeout(() => flash = null, 4000)">
    <template x-if="flash">
        <div class="badge-info mb-3 inline-block" x-text="flash"></div>
    </template>

    @foreach($items as $item)
        <div class="card p-5 mb-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold">{{ optional($item->contestant)->name }}
                        <span class="text-slate-500 text-sm">· {{ optional($item->eventCategory)->name }}</span>
                    </p>
                    <p class="text-xs text-slate-500">Queue: {{ $item->queue_number ?? '-' }}</p>
                </div>
                <div class="text-right text-sm">
                    <span class="text-slate-500">Skor saya:</span>
                    <span class="font-semibold">{{ $item->scores->sum('score') }}</span>
                </div>
            </div>

            <div class="mt-3 grid md:grid-cols-4 gap-2 items-end"
                 x-data="{ category: '{{ $categories->first()?->id }}', score: '', notes: '' }">
                <div>
                    <label class="label">Kriteria</label>
                    <select x-model="category" class="input">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} (max {{ $cat->max_score }}, w{{ $cat->weight }})</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Score</label><input x-model="score" type="number" min="0" max="100" step="0.01" class="input"></div>
                <div><label class="label">Catatan</label><input x-model="notes" class="input"></div>
                <button class="btn-primary"
                        @click="$wire.save({{ $item->id }}, parseInt(category), parseFloat(score), notes); score = ''; notes = ''">
                    Simpan
                </button>
            </div>
        </div>
    @endforeach
</div>
