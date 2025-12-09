<div>
  {{-- BARIS 1: STATISTIK HARI & MINGGU (REALTIME) --}}
  <div class="row">
    <div class="col-6">
      <div class="card">
        <div class="card-body px-4">
          <div class="row">
            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
              <div class="stats-icon purple"><i class="iconly-boldChart"></i></div>
            </div>
            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
              <h6 class="text-muted font-semibold">Total Hari Ini</h6>
              <h6 class="font-extrabold mb-0">{{ $statistics['totalToday'] }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6">
      <div class="card">
        <div class="card-body px-4">
          <div class="row">
            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
              <div class="stats-icon purple"><i class="iconly-boldChart"></i></div>
            </div>
            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
              <h6 class="text-muted font-semibold">Total Minggu Ini</h6>
              <h6 class="font-extrabold mb-0">{{ $statistics['totalCurrentWeek'] }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- BARIS 2: STATISTIK SEMESTER & TAHUN (DINAMIS MENGIKUTI FILTER) --}}
  <div class="row">
    <div class="col-6">
      <div class="card">
        <div class="card-body px-4">
          <div class="row">
            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
              <div class="stats-icon purple"><i class="iconly-boldChart"></i></div>
            </div>
            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
              {{-- Label & Nilai berubah sesuai filter semester --}}
              <h6 class="text-muted font-semibold">{{ $statistics['labelMonth'] ?? 'Total Bulan Ini' }}</h6>
              <h6 class="font-extrabold mb-0">{{ $statistics['totalCurrentMonth'] }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6">
      <div class="card">
        <div class="card-body px-4">
          <div class="row">
            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
              <div class="stats-icon purple"><i class="iconly-boldChart"></i></div>
            </div>
            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
              {{-- Label & Nilai berubah sesuai filter tahun --}}
              <h6 class="text-muted font-semibold">{{ $statistics['labelYear'] ?? 'Total Tahun Ini' }}</h6>
              <h6 class="font-extrabold mb-0">{{ $statistics['totalCurrentYear'] }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header text-center">
          <h4>Filter Data dengan Rentang Tanggal</h4>
        </div>
        
        <div class="card-body">
          {{-- INPUT FILTER (4 KOLOM) --}}
          <div class="row">
            {{-- 1. Pilih Tahun --}}
            <div class="col-sm-12 col-md-3">
              <div class="mb-3">
                <label for="filterYear" class="form-label fw-bold">Pilih Tahun:</label>
                <select wire:model.live="filterYear" id="filterYear" class="form-control">
                  <option value="">-- Pilih Tahun --</option>
                  @for($i = date('Y'); $i >= 2020; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                  @endfor
                </select>
              </div>
            </div>

            {{-- 2. Pilih Semester --}}
            <div class="col-sm-12 col-md-3">
              <div class="mb-3">
                <label for="filterSemester" class="form-label fw-bold">Pilih Semester:</label>
                <select wire:model.live="filterSemester" id="filterSemester" class="form-control">
                  <option value="">Setahun Penuh</option>
                  <option value="ganjil">Ganjil (Juli - Des)</option>
                  <option value="genap">Genap (Jan - Juni)</option>
                </select>
              </div>
            </div>

            {{-- 3. Tanggal Awal --}}
            <div class="col-sm-12 col-md-3">
              <div class="mb-3">
                <label for="start_date" class="form-label">Tanggal Awal:</label>
                <input wire:model.live="start_date" type="date" class="form-control" id="start_date">
              </div>
            </div>

            {{-- 4. Tanggal Akhir --}}
            <div class="col-sm-12 col-md-3">
              <div class="mb-3">
                <label for="end_date" class="form-label">Tanggal Akhir:</label>
                <input wire:model.live="end_date" type="date" class="form-control" id="end_date">
              </div>
            </div>
          </div>
          {{-- END INPUT FILTER --}}

          {{-- TOMBOL REFRESH (Posisi Baru: Di bawah input, rata kanan) --}}
          <div class="d-flex justify-content-end mb-2">
            <button wire:click="$refresh" class="btn btn-outline-primary btn-sm rounded shadow-sm">
              <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data Manual
            </button>
          </div>

          <div class="divider">
            <div class="divider-text fw-bold">Data akan muncul otomatis berdasarkan filter di atas</div>
          </div>

          {{-- BAGIAN SISWA BELUM BAYAR --}}
          @if($statistics['studentsNotPaidCount'] > 0)
          <div class="card bg-light border-danger border mb-4">
            <div class="card-body text-center p-3">
              <h5 class="text-danger mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Ada <b>{{ $statistics['studentsNotPaidCount'] }}</b> orang belum membayar!
              </h5>
              
              <div class="row justify-content-center">
                @foreach ($statistics['studentsNotPaidLimit'] as $student)
                <div class="col-sm-12 col-md-4 mb-2">
                  <div class="p-2 border rounded bg-white shadow-sm">
                    <small class="fw-bold d-block text-truncate">{{ $student->name }}</small>
                    <small class="text-muted">{{ $student->identification_number }}</small>
                  </div>
                </div>
                @endforeach
              </div>

              <div class="mt-3">
                <button type="button" class="btn btn-danger btn-sm font-bold" data-bs-toggle="modal"
                  data-bs-target="#notPaidModal">Lihat Detail Lengkap</button>
              </div>
              
              {{-- MODAL --}}
              <div wire:ignore.self data-bs-backdrop="static" class="modal fade text-start" id="notPaidModal" tabindex="-1"
                aria-labelledby="notPaidModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                  <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                      <h1 class="modal-title fs-5" id="notPaidModalLabel">Daftar Pelajar Belum Bayar</h1>
                      <button wire:loading.attr="disabled" type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        @foreach ($statistics['studentsNotPaid'] as $student)
                        <div class="col-sm-12 col-md-6 mb-3">
                          <div class="card border rounded shadow-sm h-100">
                            <div class="card-body">
                              <h5 class="card-title fw-bold">{{ $student->name }}</h5>
                              <p class="card-text text-muted mb-1">{{ $student->identification_number }}</p>
                              
                              <div class="mb-2">
                                <span class="badge bg-secondary">
                                  <i class="bi bi-telephone-fill"></i> {{ $student->phone_number }}
                                </span>
                              </div>
                              
                              <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-primary"><i class="bi bi-bookmark"></i> {{
                                  $student->schoolClass->name }}</span>
                                <span class="badge bg-success"><i class="bi bi-briefcase"></i> {{
                                  $student->schoolMajor->name }}</span>
                                <span class="badge bg-light-{{ $student->gender == 1 ? 'primary' : 'danger' }}"><i
                                    class="bi bi-gender-{{ $student->gender == 1 ? 'male' : 'female' }}"></i></span>
                              </div>
                            </div>
                          </div>
                        </div>
                        @endforeach
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button wire:loading.attr="disabled" type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Tutup</button>
                    </div>
                  </div>
                </div>
              </div>
              {{-- END MODAL --}}
            </div>
          </div>
          @endif
          
          {{-- INPUT PENCARIAN NAMA --}}
          <div class="mb-3">
            <div class="form-group has-icon-left">
              <div class="position-relative">
                <input wire:model.live="query" type="text" class="form-control form-control shadow-sm rounded fw-bold"
                  placeholder="Cari nama pelajar di sini...">
                <div class="form-control-icon">
                  <i class="bi bi-search"></i>
                </div>
              </div>
            </div>
          </div>
          
          {{-- TABEL DATA --}}
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr class="table-primary text-center">
                  <th scope="col">#</th>
                  <th scope="col">Nama Pelajar</th>
                  <th scope="col">Total Bayar</th>
                  <th scope="col">Tanggal</th>
                  <th scope="col">Dicatat Oleh</th>
                </tr>
              </thead>
              <tbody>
                <tr wire:loading>
                  <td colspan="5">
                    <div class="d-flex justify-content-center py-4">
                      <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                      </div>
                    </div>
                  </td>
                </tr>
                @php
                $startIndex = ($filteredResult->currentPage() - 1) * $filteredResult->perPage() + 1;
                @endphp
                @forelse ($filteredResult as $index => $cashTransaction)
                <tr wire:key="{{ $cashTransaction->id }}">
                  <th scope="row" class="text-center">{{ $startIndex + $index }}</th>
                  <td class="text-uppercase fw-bold">
                    <div class="mb-1">{{ $cashTransaction->student->name }}</div>
                    
                    <div class="d-flex gap-1">
                      <span class="badge bg-success" style="font-size: 0.7rem">
                        {{ $cashTransaction->student->schoolMajor->name }}
                      </span>
                      <span class="badge bg-primary" style="font-size: 0.7rem">
                        {{ $cashTransaction->student->schoolClass->name }}
                      </span>
                    </div>
                  </td>
                  <td class="text-end fw-bold">{{ local_amount_format($cashTransaction->amount) }}</td>
                  <td class="text-center">{{ $cashTransaction->date_paid }}</td>
                  <td class="text-center">
                    <span class="badge bg-info text-dark">
                      <i class="bi bi-person-fill"></i> {{ $cashTransaction->createdBy->name }}
                    </span>
                  </td>
                </tr>
                @empty
                <tr wire:loading.remove>
                  <td colspan="5" class="text-center py-4 text-muted fw-bold">
                    <i class="bi bi-inbox-fill display-6 d-block mb-2"></i>
                    Tidak ada data transaksi yang ditemukan.
                  </td>
                </tr>
                @endforelse
              </tbody>
              @if($filteredResult->count() > 0)
              <tfoot>
                <tr class="table-light">
                  <td colspan="2" class="fw-bold text-end">TOTAL (Sesuai Filter):</td>
                  <td colspan="3" class="fw-bold text-primary fs-5">
                    {{ local_amount_format($sumAmountDateRange) }}
                  </td>
                </tr>
              </tfoot>
              @endif
            </table>
            <div class="mt-3">
              {{ $filteredResult->links(data: ['scrollTo' => false]) }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>