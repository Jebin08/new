<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard – Sample Form</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
</head>
<body>

<!-- Mobile Overlay -->
<div class="sb-overlay" id="sidebar-overlay"></div>

<!-- ── Sidebar ──────────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-brand-icon"><i class="fas fa-file-alt"></i></div>
    <div>
      <div class="sb-brand-name">Sample Form</div>
      <div class="sb-brand-sub">Assessment Platform</div>
    </div>
  </div>

  <nav class="sb-nav">
    <div class="sb-section">Main</div>
    <a class="sb-link active"><i class="fas fa-th-large"></i> Dashboard</a>

    <div class="sb-section">Manage</div>
    <button class="sb-link" id="sidebar-add-btn"><i class="fas fa-users"></i> Applicants</button>
    <a class="sb-link"><i class="fas fa-chart-bar"></i> Reports</a>
    <a class="sb-link"><i class="fas fa-cog"></i> Settings</a>
  </nav>

  <div class="sb-footer">
    <div class="sb-user">
      <div class="sb-avatar">{{ strtoupper(substr(session('admin_name','A'),0,1)) }}</div>
      <div>
        <div class="sb-user-name">{{ session('admin_name','Admin') }}</div>
        <div class="sb-user-role">Administrator</div>
      </div>
    </div>
    <button class="btn-logout" id="logout-btn">
      <i class="fas fa-sign-out-alt"></i> Sign Out
    </button>
  </div>
</aside>

<!-- ── Main ─────────────────────────────────────────────────── -->
<div class="main-wrap">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-left">
      <button class="menu-toggle" id="menu-toggle"><i class="fas fa-bars"></i></button>
      <div>
        <div class="topbar-title">Dashboard</div>
        <div class="topbar-sub">{{ now()->format('l, d M Y') }}</div>
      </div>
    </div>
    <span class="topbar-badge"><i class="fas fa-shield-alt" style="margin-right:5px"></i>Admin</span>
  </div>

  <!-- Page -->
  <div class="page">

    <!-- Table Card -->
    <div class="table-card">

      <!-- Card Header -->
      <div class="card-head">
        <div class="card-head-title">
          <i class="fas fa-users"></i> Applicant List
        </div>
        <button class="btn-add" id="add-btn">
          <i class="fas fa-plus"></i> Add Applicant
        </button>
      </div>

      <!-- Form -->
      <div class="form-section" id="form-section">
        <div class="section-title" id="form-title">
          <i class="fas fa-user-plus"></i> Add New Applicant
        </div>

        <div id="form-alert"></div>

        <form id="applicant-form" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="applicant-id" value="">
          <input type="hidden" id="form-method" value="POST">

          <div class="form-grid">
            <div>
              <label class="f-label">Full Name <span style="color:var(--danger)">*</span></label>
              <input type="text" name="name" id="field-name" class="f-input">
              <div class="f-error" id="error-name"></div>
            </div>
            <div>
              <label class="f-label">Email Address <span style="color:var(--danger)">*</span></label>
              <input type="email" name="email" id="field-email" class="f-input">
              <div class="f-error" id="error-email"></div>
            </div>
            <div>
              <label class="f-label">Phone Number <span style="color:var(--danger)">*</span></label>
              <input type="text" name="phone" id="field-phone" class="f-input">
              <div class="f-error" id="error-phone"></div>
            </div>
            <div>
              <label class="f-label">State <span style="color:var(--danger)">*</span></label>
              <select name="state_id" id="field-state" class="f-select">
                <option value="">— Select State —</option>
                @foreach($states as $state)
                  <option value="{{ $state->id }}">{{ $state->name }}</option>
                @endforeach
              </select>
              <div class="f-error" id="error-state-id"></div>
            </div>
            <div>
              <label class="f-label">District <span style="color:var(--danger)">*</span></label>
              <select name="district_id" id="field-district" class="f-select">
                <option value="">— Select District —</option>
              </select>
              <div class="f-error" id="error-district-id"></div>
            </div>
            <div>
              <label class="f-label">Photo <span id="photo-required" style="color:var(--danger)">*</span></label>
              <input type="file" name="photo" id="field-photo" class="f-input" accept="image/*" style="padding:7px 12px;cursor:pointer">
              <div class="f-error" id="error-photo"></div>
              <div id="photo-note" style="font-size:11.5px;color:var(--primary);margin-top:3px"></div>
            </div>
          </div>

          <div class="f-actions">
            <button type="submit" class="btn-save" id="save-btn">
              <i class="fas fa-save"></i> <span id="save-btn-text">Save Applicant</span>
            </button>
            <button type="button" class="btn-cancel" id="cancel-btn">
              <i class="fas fa-times"></i> Cancel
            </button>
          </div>
        </form>
      </div>

      <!-- Alert -->
      <div class="alert-wrap" id="table-alert"></div>

      <!-- Table -->
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Applicant</th>
              <th>Phone</th>
              <th>State</th>
              <th>District</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($applicants as $applicant)
            <tr id="row-{{ $applicant->id }}">
              <td style="color:var(--muted);font-size:12px">{{ $loop->iteration }}</td>
              <td>
                @if($applicant->photo)
                  <img src="{{ asset('storage/'.$applicant->photo) }}" class="thumb" alt="Photo">
                @else
                  <span class="no-photo">—</span>
                @endif
              </td>
              <td>
                <div class="applicant-cell">
                  <div class="avatar">{{ strtoupper(substr($applicant->name,0,1)) }}</div>
                  <div>
                    <div class="a-name">{{ $applicant->name }}</div>
                    <div class="a-email">{{ $applicant->email }}</div>
                  </div>
                </div>
              </td>
              <td>{{ $applicant->phone }}</td>
              <td>{{ optional($applicant->stateMaster)->name ?? '—' }}</td>
              <td>{{ optional($applicant->districtMaster)->name ?? '—' }}</td>
              <td style="color:var(--muted);font-size:12px">{{ $applicant->created_at->format('d M Y') }}</td>
              <td>
                <div style="display:flex;gap:6px">
                  <button class="action-btn btn-edit-row editBtn"
                    title="Edit"
                    data-id="{{ $applicant->id }}"
                    data-name="{{ $applicant->name }}"
                    data-email="{{ $applicant->email }}"
                    data-phone="{{ $applicant->phone }}"
                    data-state_id="{{ $applicant->state_id }}"
                    data-district_id="{{ $applicant->district_id }}"
                    data-photo="{{ $applicant->photo }}">
                    <i class="fas fa-pen"></i>
                  </button>
                  <button class="action-btn btn-del-row deleteBtn" title="Delete" data-id="{{ $applicant->id }}">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            @empty
            <tr class="empty-row">
              <td colspan="8">
                <div class="empty-icon"><i class="fas fa-users"></i></div>
                <div>No applicants found. Click <strong>Add Applicant</strong> to get started.</div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div><!-- table-card -->
  </div><!-- page -->
</div><!-- main-wrap -->

<script>
const CSRF = '{{ csrf_token() }}';

// ── Mobile sidebar ───────────────────────────────────
$('#menu-toggle').on('click', function () {
  $('#sidebar').addClass('open');
  $('#sidebar-overlay').addClass('open');
});
$('#sidebar-overlay').on('click', function () {
  $('#sidebar').removeClass('open');
  $(this).removeClass('open');
});

// ── Logout ────────────────────────────────────────────
$('#logout-btn').on('click', function () {
  $.ajax({
    url: '{{ route("logout") }}',
    type: 'POST',
    data: { _token: CSRF },
    success: function (res) {
      if (res.status === 'success') window.location.href = res.redirect;
    }
  });
});

// ── Show / hide form ──────────────────────────────────
function showForm() {
  $('#form-section').slideDown(220);
  $('#add-btn, #sidebar-add-btn').html('<i class="fas fa-times"></i> Close');
}
function hideForm() {
  $('#form-section').slideUp(220);
  resetForm();
  $('#add-btn, #sidebar-add-btn').html('<i class="fas fa-plus"></i> Add Applicant');
}

$('#add-btn, #sidebar-add-btn').on('click', function () {
  if ($('#form-section').is(':visible')) { hideForm(); return; }
  resetForm();
  $('#form-title').html('<i class="fas fa-user-plus"></i> Add New Applicant');
  $('#save-btn-text').text('Save Applicant');
  $('#photo-required').show();
  $('#photo-note').text('');
  showForm();
});

$('#cancel-btn').on('click', hideForm);

// ── Reset form ────────────────────────────────────────
function resetForm() {
  $('#applicant-form')[0].reset();
  $('#applicant-id').val('');
  $('#form-method').val('POST');
  $('#field-district').html('<option value="">— Select District —</option>');
  $('.f-error').text('');
  $('.f-input, .f-select').removeClass('is-invalid');
  $('#form-alert').html('');
  $('#save-btn').prop('disabled', false);
}

// ── Alerts ────────────────────────────────────────────
function clearErrors() {
  $('.f-error').text('');
  $('.f-input, .f-select').removeClass('is-invalid');
  $('#form-alert').html('');
}

function showFormAlert(msg, type) {
  const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
  $('#form-alert').html(`<div class="alert alert-${type}"><i class="fas ${icon}"></i> ${msg}</div>`);
}

function showTableAlert(msg, type) {
  const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
  $('#table-alert').html(`<div class="alert alert-${type}"><i class="fas ${icon}"></i> ${msg}</div>`);
  setTimeout(() => $('#table-alert').html(''), 3000);
}

// ── Load districts ────────────────────────────────────
function loadDistricts(stateId, selected = '') {
  $('#field-district').html('<option value="">Loading...</option>');
  if (!stateId) { $('#field-district').html('<option value="">— Select District —</option>'); return; }

  $.get(`{{ url('/districts') }}/${stateId}`, function (res) {
    let html = '<option value="">— Select District —</option>';
    res.districts.forEach(d => {
      html += `<option value="${d.id}" ${d.id == selected ? 'selected' : ''}>${d.name}</option>`;
    });
    $('#field-district').html(html);
  });
}

$('#field-state').on('change', function () { loadDistricts($(this).val()); });

// ── Edit ──────────────────────────────────────────────
$('.editBtn').on('click', function () {
  const d = $(this).data();
  resetForm();
  $('#form-title').html('<i class="fas fa-user-edit"></i> Edit Applicant');
  $('#applicant-id').val(d.id);
  $('#form-method').val('PUT');
  $('#save-btn-text').text('Update Applicant');
  $('#photo-required').hide();
  $('#field-name').val(d.name);
  $('#field-email').val(d.email);
  $('#field-phone').val(d.phone);
  $('#field-state').val(d.state_id);
  loadDistricts(d.state_id, d.district_id);
  if (d.photo) $('#photo-note').text('Current photo exists. Upload only to replace it.');
  showForm();
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

// ── Submit ────────────────────────────────────────────
$('#applicant-form').on('submit', function (e) {
  e.preventDefault();
  clearErrors();

  const id  = $('#applicant-id').val();
  const url = id ? `{{ url('/applicants') }}/${id}` : '{{ route("applicants.store") }}';
  const fd  = new FormData(this);
  if (id) fd.append('_method', 'PUT');

  $('#save-btn').prop('disabled', true);
  $('#save-btn-text').text(id ? 'Updating...' : 'Saving...');

  $.ajax({
    url, type: 'POST', data: fd,
    processData: false, contentType: false,
    success: function (res) {
      if (res.status === 'success') {
        showFormAlert(res.message, 'success');
        setTimeout(() => location.reload(), 900);
      }
    },
    error: function (xhr) {
      $('#save-btn').prop('disabled', false);
      $('#save-btn-text').text(id ? 'Update Applicant' : 'Save Applicant');
      if (xhr.status === 422) {
        $.each(xhr.responseJSON.errors, function (field, msgs) {
          $(`[name="${field}"]`).addClass('is-invalid');
          $(`#error-${field.replace('_', '-')}`).text(msgs[0]);
        });
      } else if (xhr.status === 401) {
        window.location.href = xhr.responseJSON.redirect;
      } else {
        showFormAlert('Something went wrong. Please try again.', 'error');
      }
    }
  });
});

// ── Delete ────────────────────────────────────────────
$('.deleteBtn').on('click', function () {
  if (!confirm('Delete this applicant? This cannot be undone.')) return;
  const id = $(this).data('id');

  $.ajax({
    url: `{{ url('/applicants') }}/${id}`,
    type: 'POST',
    data: { _token: CSRF, _method: 'DELETE' },
    success: function (res) {
      if (res.status === 'success') {
        showTableAlert(res.message, 'success');
        setTimeout(() => location.reload(), 700);
      }
    },
    error: function (xhr) {
      if (xhr.status === 401) window.location.href = xhr.responseJSON.redirect;
      else showTableAlert('Delete failed. Please try again.', 'error');
    }
  });
});
</script>
</body>
</html>
