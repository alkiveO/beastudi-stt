<div>
    @section('title_dashboard', 'Detail Monitoring: ' .$mahasiswa->nama)
 
    <div class="container-fluid">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('admin.master-data') }}"
                       class="btn btn-light btn-sm me-2"
                       title="Kembali ke Master Data">
                        <i class="material-icons" style="vertical-align: middle;">
                            arrow_back
                        </i>
                    </a>
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label text-dark">Semester</label>
                            <div class="dropdown bootstrap-select default-select form-control wide" wire:ignore>
                                <select id="semester-select" class="default-select form-control wide" wire:model.debounce.300='semester'>
                                    <option hidden>Nothing Selected</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-dark">Periode</label>
                            <div class="dropdown bootstrap-select default-select form-control wide" wire:ignore>
                                <select id="periode-select" class="default-select form-control wide" wire:model.debounce.300='periode_id'>
                                    <option hidden>Nothing Selected</option>
                                    @foreach($list_periode as $periode)
                                    <option value="{{ $periode->id }}">{{ $periode->nama }} | {{$periode->jenis_semester}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    @include('partials.modal-update-status-monitoring')
                </div>
{{-- ================= INFO WAKTU INPUT ================= --}}
@if($monitoring)
    <div class="alert alert-light border small mb-3">
        <div class="d-flex justify-content-between flex-wrap">
            <div>
                <i class="fa fa-calendar-plus me-1 text-success"></i>
                <strong>Dibuat:</strong>
                {{ $monitoring->created_at->translatedFormat('d F Y H:i') }}
            </div>

            <div>
                <i class="fa fa-calendar-check me-1 text-primary"></i>
                <strong>Terakhir Diperbarui:</strong>
                {{ $monitoring->updated_at->translatedFormat('d F Y H:i') }}
            </div>
        </div>
    </div>
@endif
                @if($semester && $periode_id)
                    <form wire:submit.prevent='update'>
                        <div class="card-header">
                            <h5 class="mb-0">Data Diri</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="tanggal_isi" class="form-label text-dark">
                                            Tanggal Isi
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_isi" autocomplete="off" wire:model.debounce='tanggal_isi'>
                                        <span class="required text-danger">@error('tanggal_isi') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="nim" class="form-label text-dark">
                                            NIM
                                        </label>
                                        <input type="number" class="form-control" id="nim" autocomplete="off" wire:model.debounce='nim' disabled>
                                        <span class="required text-danger">@error('nim') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="ips" class="form-label text-dark">
                                            IPS
                                        </label>
                                        <input type="text" class="form-control" id="ips" autocomplete="off" wire:model.debounce='ips' oninput="validateNumberInput(event)" maxlength="4">
                                        <span class="required text-danger">@error('ips') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="ipk" class="form-label text-dark">
                                            IPK
                                        </label>
                                        <input type="text" class="form-control" id="ipk" autocomplete="off" wire:model.debounce='ipk' oninput="validateNumberInput(event)" maxlength="4">
                                        <span class="required text-danger">@error('ipk') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3" wire:ignore>
                                        <label class="form-label text-dark">Pembimbing Akademik</label>
                                        <select id="bootstrap-select" class="default-select pa-select form-control wide" wire:model.debounce='pembimbing_akademik_id'>
                                            <option hidden>Nothing Selected</option>
                                            @foreach($pembimbing_akademik as $pa)
                                            <option value="{{ $pa->id }}">{{ $pa->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="required text-danger">@error('pembimbing_akademik_id') {{ $message }} @enderror</span>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3" wire:ignore>
                                        <label class="form-label text-dark">Kontribusi Khusus</label>
                                        <select id="bootstrap-select" class="default-select kontribusi-select form-control wide" wire:model.debounce='kontribusi_khusus_id'>
                                            <option hidden>Nothing Selected</option>
                                            @foreach($kontribusi_khusus as $kontribusi)
                                            <option value="{{ $kontribusi->id }}">{{ $kontribusi->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="required text-danger">@error('kontribusi_khusus_id') {{ $message }} @enderror</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-header">
                            <h5 class="mb-0">Evaluasi dan Rencana</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="deskripsi_capaian" class="form-label text-dark">
                                            Capaian Semester
                                        </label>
                                        <textarea class="form-control monitoring" id="deskripsi_capaian" autocomplete="off" wire:model.debounce='deskripsi_capaian' style="resize:none;" data-word-counter placeholder="Ceritakan capaianmu di semester ini maks. 500 kata"></textarea>
                                        <small class="text-muted d-block text-end mb-1" data-word-count-for="deskripsi_capaian">0 / 500 kata</small>
                                        <span class="required text-danger">@error('deskripsi_capaian') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="deskripsi_kendala" class="form-label text-dark">
                                            Kendala Semester
                                        </label>
                                        <textarea class="form-control monitoring" id="deskripsi_kendala" autocomplete="off" wire:model.debounce='deskripsi_kendala' style="resize:none;" data-word-counter placeholder="Ceritakan kendalamu di semester ini maks. 500 kata"></textarea>
                                        <small class="text-muted d-block text-end mb-1" data-word-count-for="deskripsi_kendala">0 / 500 kata</small>
                                        <span class="required text-danger">@error('deskripsi_kendala') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="deskripsi_rencana" class="form-label text-dark">
                                            Rencana Semester Selanjutnya
                                        </label>
                                        <textarea class="form-control monitoring" id="deskripsi_rencana" autocomplete="off" wire:model.debounce='deskripsi_rencana' style="resize:none;" data-word-counter placeholder="Ceritakan rencanamu di semester depan maks. 500 kata"></textarea>
                                        <small class="text-muted d-block text-end mb-1" data-word-count-for="deskripsi_rencana">0 / 500 kata</small>
                                        <span class="required text-danger">@error('deskripsi_rencana') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-header">
                            <h5 class="mb-0">Bukti Dokumen</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <h5>Kegiatan lomba atau prestasi</h5>
                                    @forelse($prestasi as $item)
                                    <div class="d-flex justify-content-between">
                                        <p class="text-dark">{{ $loop->iteration }}. {{ $item->nama }}</p>
                                        <p class="text-dark">{{ $item->kategori_prestasi->nama }}</p>
                                        <p><a href="{{ Storage::url($item->file) }}" target="_blank" class="text-dark">Lihat Dokumen</a></p>
                                        <livewire:admin.edit-prestasi-kategori
                                            :prestasiId="$item->id"
                                            :key="'edit-kategori-'.$item->id"
                                        />
                                    </div>
                                    @empty
                                        <p>Belum ada prestasi yang ditambahkan.</p>
                                    @endforelse
                                </div>
                            </div>

                            @if($file_spb || $file_lpj)
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <h5>Dokumen SPK & LPJ</h5>

                                    @if($file_spb)
                                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="padding-right:10%;">
                                            <p class="text-dark mb-0">SPK</p>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($status_file_spb == 'terima')
                                                    <span class="badge bg-success">Diterima</span>
                                                @elseif($status_file_spb == 'tolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                                @endif
                                                <a href="{{ asset('storage/monitoring/file-spb/' . $file_spb) }}" target="__blank" class="text-dark">Lihat Dokumen</a>
                                                @if($status_file_spb != 'terima')
                                                    <button type="button" class="btn btn-sm btn-success" wire:click='konfirmasiTerima("spb")'>Terima</button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger" wire:click='konfirmasiTolak("spb")'>Tolak</button>
                                            </div>
                                        </div>
                                        @if($status_file_spb == 'tolak' && $keterangan_file_spb)
                                            <div class="alert alert-danger py-2 mt-1 small">Keterangan: {{ $keterangan_file_spb }}</div>
                                        @endif
                                    @endif
                                    @if($file_lpj)
                                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="padding-right:10%;">
                                            <p class="text-dark mb-0">LPJ</p>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($status_file_lpj == 'terima')
                                                    <span class="badge bg-success">Diterima</span>
                                                @elseif($status_file_lpj == 'tolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                                @endif
                                                <a href="{{ asset('storage/monitoring/file-lpj/' . $file_lpj) }}" target="__blank" class="text-dark">Lihat Dokumen</a>
                                                @if($status_file_lpj != 'terima')
                                                    <button type="button" class="btn btn-sm btn-success" wire:click='konfirmasiTerima("lpj")'>Terima</button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger" wire:click='konfirmasiTolak("lpj")'>Tolak</button>
                                            </div>
                                        </div>
                                        @if($status_file_lpj == 'tolak' && $keterangan_file_lpj)
                                            <div class="alert alert-danger py-2 mt-1 small">Keterangan: {{ $keterangan_file_lpj }}</div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if($monitoring)
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <h5>Upload Dokumen (Admin)</h5>
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label text-dark small">Dokumen SPK (PDF, maks 2MB)</label>
                                            <input type="file" class="form-control" wire:model='upload_file_spb' accept=".pdf">
                                            @error('upload_file_spb') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label text-dark small">Dokumen LPJ (PDF, maks 2MB)</label>
                                            <input type="file" class="form-control" wire:model='upload_file_lpj' accept=".pdf">
                                            @error('upload_file_lpj') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-primary w-100" wire:click='uploadDokumen' wire:loading.attr='disabled'>Upload</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="card-footer" style="border: none;">
                            <div>
                                <button type="submit" class="btn btn-primary">Edit Data</button>
                                @if($monitoring)
                                <button type="button" class="btn btn-primary" wire:click='updateStatus("{{ $mahasiswa->nim }}", "{{ $semester  }}", "{{ $periode_id }}")'>
                                    Update Status
                                </button>
                                @endif
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @push('script')
        <script>
            function validateNumberInput(event) {
                const input = event.target;
                let value = input.value;
                value = value.replace(/[^0-9.]/g, '');
                
                // Limit to 4 chars
                if (value.length > 4) {
                    value = value.slice(0, 4);
                }
                
                input.value = value;
            }

            // Penghitung dan pembatas maksimal 500 kata untuk tiga textarea monitoring.
            const MAX_MONITORING_WORDS = 500;

            function getWordCount(value) {
                const trimmed = value.trim();
                return trimmed ? trimmed.split(/\s+/u).length : 0;
            }

            function updateMonitoringWordCounter(textarea) {
                const counter = document.querySelector(
                    `[data-word-count-for="${textarea.id}"]`
                );

                if (!counter) return;

                const count = getWordCount(textarea.value);
                counter.textContent = `${count} / ${MAX_MONITORING_WORDS} kata`;
                counter.classList.toggle('text-danger', count >= MAX_MONITORING_WORDS);
                counter.classList.toggle('text-muted', count < MAX_MONITORING_WORDS);
            }

            function initMonitoringWordCounters() {
                document.querySelectorAll('textarea[data-word-counter]').forEach(textarea => {
                    updateMonitoringWordCounter(textarea);
                });
            }

            // Capture dijalankan sebelum listener input Livewire agar nilai yang
            // sudah dibatasi ikut tersinkron ke komponen Livewire.
            document.addEventListener('input', function (event) {
                const textarea = event.target;

                if (!textarea.matches('textarea[data-word-counter]')) return;

                const words = textarea.value.trim()
                    ? textarea.value.trim().split(/\s+/u)
                    : [];

                if (words.length > MAX_MONITORING_WORDS) {
                    textarea.value = words.slice(0, MAX_MONITORING_WORDS).join(' ');
                }

                updateMonitoringWordCounter(textarea);
            }, true);

            function initSelectPicker() {
                $('#bootstrap-select').selectpicker();

                let selects = document.querySelectorAll('#bootstrap-select');
                selects.forEach(select => {
                    $(select).selectpicker();
                });
            }

            document.addEventListener('livewire:load', function () {
                initSelectPicker();
                initMonitoringWordCounters();
            });

            document.addEventListener('livewire:update', function () {
                initSelectPicker();
                initMonitoringWordCounters();
            });

            $('#semester-select').on('changed.bs.select', function () {
                var selectedSemester = $(this).val();
                @this.set('semester_select', selectedSemester);
            });

            $('#periode-select').on('changed.bs.select', function () {
                var selectedPeriode = $(this).val();
                @this.set('periode_select', selectedPeriode);
            });

            Livewire.on('clearSelect', () => {
                $('.kontribusi-select, .pa-select')
                    .selectpicker('destroy')
                    .selectpicker();
            })

            Livewire.on('kontribusiSelect', (value) => {
                $('.kontribusi-select').val(value);
                $('.kontribusi-select').selectpicker('refresh');
            })

            Livewire.on('paSelect', (value) => {
                $('.pa-select').val(value);
                $('.pa-select').selectpicker('refresh');
            })

            Livewire.on('showUpdateStatusMonitoringModal', (nim, semester, periode_id) => {
                $('#updateStatusMonitoringModal').modal('show');

                Livewire.emitTo('admin.update-status-monitoring', 'setMonitoring', nim, semester, periode_id);
            })

            Livewire.on('closeUpdateStatusMonitoringModal', () => {
                $('#updateStatusMonitoringModal').modal('hide');
            })

            Livewire.on('confirmTerimaDokumen', (jenis) => {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Dokumen ' + jenis.toUpperCase() + ' akan diterima.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Terima',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.emit('terimaDokumen', jenis);
                    }
                });
            })

            Livewire.on('confirmTolakDokumen', (jenis) => {
                Swal.fire({
                    title: 'Tolak Dokumen ' + jenis.toUpperCase(),
                    input: 'textarea',
                    inputPlaceholder: 'Tulis alasan penolakan...',
                    inputAttributes: {
                        maxlength: '500',
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    inputValidator: (value) => {
                        if (!value || !value.trim()) {
                            return 'Keterangan alasan penolakan wajib diisi';
                        }
                    },
                }).then((result) => {
                    if (result.isConfirmed && result.value && result.value.trim()) {
                        Livewire.emit('simpanTolak', jenis, result.value.trim());
                    }
                });
            })
        </script>
    @endpush
</div>