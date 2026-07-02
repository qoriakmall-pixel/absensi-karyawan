<?php
require 'db.php';

// Menangani form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $name = $conn->real_escape_string($_POST['employee_name']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "INSERT INTO attendance (employee_name, status) VALUES ('$name', '$status')";
    if ($conn->query($sql) === TRUE) {
        $message = "Absensi berhasil dicatat!";
        $msgType = "success";
    } else {
        $message = "Error: " . $conn->error;
        $msgType = "error";
    }
}

// Mengambil data absensi
$result = $conn->query("SELECT * FROM attendance ORDER BY date_time DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Custom dropdown style for dark theme */
        select option {
            background: #1e1b4b; /* bg-indigo-950 */
            color: white;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 min-h-screen text-gray-100 py-10">

<div class="container mx-auto px-4 max-w-5xl animate-fade-in">
    <div class="text-center mb-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-3 text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-purple-400 drop-shadow-sm">Sistem Absensi Karyawan</h1>
        <p class="text-indigo-200/80 text-lg">Catat kehadiran Anda dengan cepat dan mudah.</p>
    </div>

    <?php if (isset($message)): ?>
        <div class="mb-8 p-4 rounded-xl shadow-lg <?php echo $msgType == 'success' ? 'bg-emerald-500/10 text-emerald-300 border-l-4 border-emerald-500' : 'bg-rose-500/10 text-rose-300 border-l-4 border-rose-500'; ?> glass max-w-2xl mx-auto flex items-center">
            <span class="mr-3">
                <?php if($msgType == 'success'): ?>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <?php else: ?>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <?php endif; ?>
            </span>
            <p><?php echo $message; ?></p>
        </div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-3 gap-8 items-start">
        <!-- Form Section -->
        <div class="lg:col-span-1">
            <div class="glass p-8 rounded-2xl shadow-2xl relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl group-hover:bg-purple-500/20 transition-all duration-700"></div>
                
                <h2 class="text-2xl font-semibold mb-6 text-white relative z-10 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Input Absen
                </h2>
                <form action="index.php" method="POST" class="space-y-5 relative z-10">
                    <div>
                        <label for="employee_name" class="block text-sm font-medium text-indigo-200/90 mb-2">Nama Karyawan</label>
                        <input type="text" id="employee_name" name="employee_name" required placeholder="Masukkan nama..."
                            class="w-full px-4 py-3 bg-slate-900/50 border border-indigo-500/30 rounded-xl focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 text-white placeholder-indigo-300/30 transition-all">
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-indigo-200/90 mb-2">Status Kehadiran</label>
                        <div class="relative">
                            <select id="status" name="status" required 
                                class="w-full px-4 py-3 bg-slate-900/50 border border-indigo-500/30 rounded-xl focus:outline-none focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 text-white transition-all appearance-none cursor-pointer">
                                <option value="Hadir">✅ Hadir</option>
                                <option value="Izin">📝 Izin</option>
                                <option value="Sakit">🤒 Sakit</option>
                                <option value="Alpa">❌ Alpa</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-indigo-300">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="submit" 
                        class="w-full py-3.5 px-4 mt-4 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-400 hover:to-purple-400 text-white font-medium rounded-xl shadow-lg transform transition-all duration-300 hover:-translate-y-1 hover:shadow-indigo-500/30 active:scale-95 flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Simpan Data
                    </button>
                </form>
            </div>
        </div>

        <!-- Table Section -->
        <div class="lg:col-span-2">
            <div class="glass p-8 rounded-2xl shadow-2xl relative overflow-hidden">
                <div class="absolute -left-10 -bottom-10 w-60 h-60 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
                
                <h2 class="text-2xl font-semibold mb-6 text-white flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Riwayat Kehadiran
                </h2>
                
                <div class="overflow-x-auto rounded-xl border border-indigo-500/20 bg-slate-900/30">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-indigo-500/20 bg-slate-900/50 text-indigo-200/80 text-xs font-semibold uppercase tracking-widest">
                                <th class="py-4 px-6">Nama Karyawan</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Waktu Record</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-200 divide-y divide-indigo-500/10">
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr class="hover:bg-indigo-500/5 transition-colors duration-200 group">
                                        <td class="py-4 px-6 font-medium group-hover:text-white transition-colors"><?php echo htmlspecialchars($row['employee_name']); ?></td>
                                        <td class="py-4 px-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border
                                                <?php 
                                                    if($row['status'] == 'Hadir') echo 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20';
                                                    elseif($row['status'] == 'Izin') echo 'bg-blue-500/10 text-blue-400 border-blue-500/20';
                                                    elseif($row['status'] == 'Sakit') echo 'bg-amber-500/10 text-amber-400 border-amber-500/20';
                                                    else echo 'bg-rose-500/10 text-rose-400 border-rose-500/20';
                                                ?>
                                            ">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-sm text-indigo-200/70 text-right font-mono">
                                            <?php echo date('d M Y, H:i', strtotime($row['date_time'])); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-indigo-500/30 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        <p class="text-indigo-300/60">Belum ada data absensi tercatat.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
