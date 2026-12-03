import './bootstrap';
import 'bootstrap';
import $ from 'jquery';
window.$ = window.jQuery = $;

/**
 * Pertemuan 9 — jQuery Ajax: cek sisa kursi tanpa reload halaman.
 * Dipicu oleh event change pada <select id="course_id"> di halaman
 * resources/views/enrollments/create.blade.php.
 */
$(document).on('change', '#course_id', function () {
    const id = this.value;
    const $box = $('#availability');

    if (!id) {
        $box
            .removeClass('alert-success alert-danger')
            .addClass('alert-secondary')
            .text('Pilih kursus untuk melihat sisa kursi.');
        return;
    }

    $box
        .removeClass('alert-success alert-danger')
        .addClass('alert-secondary')
        .text('Memuat ketersediaan...');

    $.ajax({
        url: `/courses/${id}/availability`,
        method: 'GET',
        dataType: 'json',
        success(data) {
            $box
                .removeClass('alert-secondary alert-danger')
                .addClass('alert-success')
                .text(`${data.remaining} kursi tersisa untuk ${data.course}.`);
        },
        error() {
            $box
                .removeClass('alert-secondary alert-success')
                .addClass('alert-danger')
                .text('Gagal memuat ketersediaan kursus.');
        }
    });
});

/**
 * Pertemuan 13 — Progressive Enhancement: Live Search jQuery Ajax
 * dengan Debounce 300 ms, Filter Status, dan Ajax Pagination.
 * Form GET tetap berfungsi penuh saat JavaScript dimatikan.
 */
let searchTimer;

function loadCourses(url = null) {
    const $form = $('#course-filter-form');
    if (!$form.length) {
        return;
    }

    const baseUrl = url || $form.attr('action') || '/courses';
    const q = ($('#live-search').val() || '').trim();
    const status = ($('#status-filter').val() || '').trim();
    const $feedback = $('#search-feedback');

    const targetUrl = new URL(baseUrl, window.location.origin);

    if (q !== '') {
        targetUrl.searchParams.set('q', q);
    } else {
        targetUrl.searchParams.delete('q');
    }

    if (status !== '') {
        targetUrl.searchParams.set('status', status);
    } else {
        targetUrl.searchParams.delete('status');
    }

    const ajaxUrl = new URL(targetUrl.toString());
    ajaxUrl.searchParams.set('partial', '1');

    $feedback
        .removeClass('d-none text-danger')
        .addClass('text-secondary')
        .text('Memuat daftar kursus...');

    $.get(ajaxUrl.toString())
        .done(function (html) {
            $('#course-results').replaceWith(html);
            $feedback.addClass('d-none').text('');

            // Sinkronkan URL browser tanpa parameter partial=1 agar tetap bersih & dapat di-bookmark
            const cleanRelativeUrl = targetUrl.pathname + (targetUrl.search ? targetUrl.search : '');
            window.history.replaceState({}, '', cleanRelativeUrl);
        })
        .fail(function () {
            $feedback
                .removeClass('d-none text-secondary')
                .addClass('text-danger')
                .text('Gagal memuat hasil kursus. Silakan coba lagi atau klik tombol Cari.');
        });
}

// Debounce 300 ms saat mengetik di input live-search
$(document).on('input', '#live-search', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
        loadCourses();
    }, 300);
});

// Langsung muat ulang hasil saat dropdown status berubah
$(document).on('change', '#status-filter', function () {
    clearTimeout(searchTimer);
    loadCourses();
});

// Intercept klik link pagination di dalam #course-results saat Ajax aktif
$(document).on('click', '#course-results .pagination a', function (e) {
    e.preventDefault();
    const url = $(this).attr('href');
    if (url) {
        loadCourses(url);
    }
});

/**
 * UAS Project Akhir — fitur hiding password.
 * Tombol dengan atribut data-toggle-password="#idInput" akan mengganti
 * type input antara "password" (tersembunyi) dan "text" (terlihat).
 */
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle-password]');
    if (!button) return;

    const input = document.querySelector(button.dataset.togglePassword);
    if (!input) return;

    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Sembunyikan' : 'Lihat';
    button.setAttribute('aria-pressed', show ? 'true' : 'false');
    button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
});


/**
 * UAS Project Akhir 15 — Pratinjau foto participant sebelum upload
 */
document.addEventListener('change', (event) => {
    const input = event.target.closest('input[type="file"][data-photo-preview]');
    if (!input || !input.files || !input.files[0]) return;

    const preview = document.querySelector(input.dataset.photoPreview);
    if (!preview) return;

    const file = input.files[0];
    if (!file.type.startsWith('image/')) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        if (e.target && e.target.result) {
            preview.src = e.target.result;
        }
    };
    reader.readAsDataURL(file);
});
