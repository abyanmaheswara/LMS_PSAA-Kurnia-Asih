<?php
// File: views/admin/form_materi.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}

// 2. Logika Edit vs Tambah
$is_edit_mode = false;
$materi_id = null;
$materi = [
    'judul' => '',
    'konten' => '',
    'tipe_konten' => 'teks',
    'mapel_id' => ''
];

if (isset($_GET['id'])) {
    $is_edit_mode = true;
    $materi_id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT m.*, mp.tingkat_id FROM materi m JOIN mata_pelajaran mp ON m.mapel_id = mp.id WHERE m.id = ?");
    $stmt->execute([$materi_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $materi = $data;
        $selected_tingkat_id = $data['tingkat_id']; // Get the tingkat_id for the current materi
    } else {
        $_SESSION['error_message'] = "Materi tidak ditemukan.";
        echo "<script>window.location.href='" . base_url('views/admin/manage_materi.php') . "';</script>";
        exit();
    }
}

// 3. Ambil Tingkat Pendidikan
try {
    $stmt_tingkat = $pdo->query("SELECT id, nama_tingkat FROM tingkat_pendidikan ORDER BY id");
    $tingkat_list = $stmt_tingkat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $tingkat_list = [];
}

// 4. Ambil Mata Pelajaran (Initial load for edit mode or empty for add mode)
$mapel_list = [];
if ($is_edit_mode && isset($selected_tingkat_id)) {
    try {
        $stmt_mapel = $pdo->prepare("SELECT id, nama_pelajaran FROM mata_pelajaran WHERE tingkat_pendidikan_id = ? ORDER BY nama_pelajaran");
        $stmt_mapel->execute([$selected_tingkat_id]);
        $mapel_list = $stmt_mapel->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $mapel_list = [];
    }
} else if (!$is_edit_mode && !empty($tingkat_list)) {
    // For add mode, if there are tingkat_pendidikan, load subjects for the first one by default
    // Or leave empty if preferred to force selection
    try {
        $default_tingkat_id = $tingkat_list[0]['id'];
        $stmt_mapel = $pdo->prepare("SELECT id, nama_pelajaran FROM mata_pelajaran WHERE tingkat_pendidikan_id = ? ORDER BY nama_pelajaran");
        $stmt_mapel->execute([$default_tingkat_id]);
        $mapel_list = $stmt_mapel->fetchAll(PDO::FETCH_ASSOC);
        $selected_tingkat_id = $default_tingkat_id; // Set default selected tingkat for add mode
    } catch (PDOException $e) {
        $mapel_list = [];
    }
}

$form_action = $is_edit_mode
    ? base_url('controllers/materi_controller.php?action=update&id=' . $materi_id)
    : base_url('controllers/materi_controller.php?action=add');
?>

<div class="mx-auto max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-100 p-6 sm:p-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 border-b border-slate-100 pb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                <?php echo $is_edit_mode ? 'Edit Materi Belajar' : 'Buat Materi Baru'; ?>
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Lengkapi formulir di bawah ini dengan teliti.
            </p>
        </div>
        <a href="<?php echo base_url('views/admin/manage_materi.php'); ?>" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali
        </a>
    </div>

    <form action="<?php echo $form_action; ?>" method="POST" class="space-y-6">

        <div>
            <label for="judul" class="block text-sm font-bold text-slate-700 mb-2">Judul Materi</label>
            <div class="relative rounded-xl shadow-sm">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <input type="text" name="judul" id="judul" required
                    class="block w-full rounded-xl border-slate-300 pl-10 py-3 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition-all"
                    placeholder="Contoh: Pengenalan Tajwid Dasar"
                    value="<?php echo htmlspecialchars($materi['judul']); ?>">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            <div>
                <label for="tingkat_id" class="block text-sm font-bold text-slate-700 mb-2">Tingkat Pendidikan</label>
                <div class="relative rounded-xl shadow-sm">
                     <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <select id="tingkat_id" name="tingkat_id" required
                        class="block w-full rounded-xl border-slate-300 pl-10 py-3 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition-all cursor-pointer">
                        <option value="">-- Pilih Tingkat Pendidikan --</option>
                        <?php foreach ($tingkat_list as $tingkat): ?>
                            <option value="<?php echo $tingkat['id']; ?>" <?php echo (isset($selected_tingkat_id) && $selected_tingkat_id == $tingkat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tingkat['nama_tingkat']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="mapel_id" class="block text-sm font-bold text-slate-700 mb-2">Mata Pelajaran</label>
                <div class="relative rounded-xl shadow-sm">
                     <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <select id="mapel_id" name="mapel_id" required
                        class="block w-full rounded-xl border-slate-300 pl-10 py-3 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition-all cursor-pointer">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php foreach ($mapel_list as $mapel): ?>
                            <option value="<?php echo $mapel['id']; ?>" <?php echo ($materi['mapel_id'] == $mapel['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($mapel['nama_pelajaran']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="tipe_konten" class="block text-sm font-bold text-slate-700 mb-2">Tipe Konten</label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <select id="tipe_konten" name="tipe_konten" required onchange="togglePlaceholder()"
                        class="block w-full rounded-xl border-slate-300 pl-10 py-3 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition-all cursor-pointer">
                        <option value="teks" <?php echo ($materi['tipe_konten'] == 'teks') ? 'selected' : ''; ?>>Artikel / Teks Bacaan</option>
                        <option value="video" <?php echo ($materi['tipe_konten'] == 'video') ? 'selected' : ''; ?>>Video Youtube</option>
                    </select>
                </div>
            </div>
        </div>

        <div>
            <label for="konten" class="block text-sm font-bold text-slate-700 mb-2">Isi Konten / Link</label>

            <div class="rounded-lg bg-blue-50 p-4 mb-3 border border-blue-100 flex gap-3">
                <svg class="h-5 w-5 text-blue-500 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                <div class="text-xs text-blue-700">
                    <p class="font-bold mb-1">Panduan Pengisian:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Jika Tipe <strong>Teks</strong>: Tuliskan materi lengkap di sini.</li>
                        <li>Jika Tipe <strong>Video</strong>: Masukkan Link Embed Youtube. <br>
                            <span class="opacity-75">(Contoh: https://www.youtube.com/embed/dQw4w9WgXcQ)</span>
                        </li>
                    </ul>
                </div>
            </div>

            <textarea id="konten" name="konten" rows="12" required
                class="block w-full rounded-xl border-slate-300 bg-slate-50 p-4 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm font-mono transition-all"
                placeholder="Mulai menulis konten di sini..."><?php echo htmlspecialchars($materi['konten']); ?></textarea>
        </div>

        <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a href="<?php echo base_url('views/admin/manage_materi.php'); ?>"
               class="inline-flex justify-center items-center px-6 py-3 border border-slate-300 shadow-sm text-sm font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                Batal
            </a>

            <button type="submit"
                class="inline-flex justify-center items-center px-8 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-gradient-to-r from-indigo-600 to-violet-600 shadow-lg shadow-indigo-200 hover:shadow-indigo-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                <?php echo $is_edit_mode ? 'Simpan Perubahan' : 'Terbitkan Materi'; ?>
                <svg class="ml-2 -mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </button>
        </div>

    </form>
</div>

<script>
function togglePlaceholder() {
    const tipe = document.getElementById('tipe_konten').value;
    const konten = document.getElementById('konten');

    if (tipe === 'video') {
        konten.placeholder = "Tempel link embed YouTube di sini (https://www.youtube.com/embed/...)";
        konten.rows = 4; // Pendekkan textarea kalau cuma buat link
    } else {
        konten.placeholder = "Mulai menulis materi pelajaran lengkap di sini...";
        konten.rows = 12; // Panjangkan textarea buat nulis artikel
    }
}
// Jalankan saat halaman load
document.addEventListener('DOMContentLoaded', togglePlaceholder);

// JavaScript for dependent dropdowns
const tingkatDropdown = document.getElementById('tingkat_id');
const mapelDropdown = document.getElementById('mapel_id');
const initialMapelId = '<?php echo $materi['mapel_id']; ?>'; // Get the currently selected mapel_id in edit mode

function loadSubjects(tingkatId, selectedMapelId = null) {
    if (!tingkatId) {
        mapelDropdown.innerHTML = '<option value="">-- Pilih Mata Pelajaran --</option>';
        mapelDropdown.disabled = true;
        return;
    }

    mapelDropdown.disabled = false;
    mapelDropdown.innerHTML = '<option value="">Memuat...</option>';

    fetch(`<?php echo base_url('controllers/materi_controller.php?action=get_subjects_by_tingkat'); ?>&tingkat_id=${tingkatId}`)
        .then(response => response.json())
        .then(data => {
            mapelDropdown.innerHTML = '<option value="">-- Pilih Mata Pelajaran --</option>';
            if (data.error) {
                console.error('Error loading subjects:', data.error);
                // Optionally display an error message to the user
                return;
            }
            data.forEach(mapel => {
                const option = document.createElement('option');
                option.value = mapel.id;
                option.textContent = mapel.nama_pelajaran;
                if (selectedMapelId && selectedMapelId == mapel.id) {
                    option.selected = true;
                }
                mapelDropdown.appendChild(option);
            });

            // If in add mode and a default tingkat was selected, ensure mapelDropdown has a value
            <?php if (!$is_edit_mode && isset($selected_tingkat_id) && !empty($mapel_list)): ?>
                if (mapelDropdown.value === "" && mapelDropdown.options.length > 1) {
                    mapelDropdown.value = mapelDropdown.options[1].value; // Select the first available subject
                }
            <?php endif; ?>
        })
        .catch(error => {
            console.error('Fetch error:', error);
            mapelDropdown.innerHTML = '<option value="">Gagal memuat mapel</option>';
            mapelDropdown.disabled = true;
        });
}

tingkatDropdown.addEventListener('change', function() {
    loadSubjects(this.value);
});

// Initial load on page load
document.addEventListener('DOMContentLoaded', function() {
    const initialTingkatId = tingkatDropdown.value;
    if (initialTingkatId) {
        loadSubjects(initialTingkatId, initialMapelId);
    } else {
        mapelDropdown.disabled = true;
    }
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>