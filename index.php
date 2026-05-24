<?php
// Керекті файлдарды қосамыз
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/app/Repositories/StudentRepository.php';

// Репозиторийді құрамыз
$studentRepo = new StudentRepository($db);
$students = $studentRepo->getAllWithGrades();
$stats = $studentRepo->getStats();
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Студенттердің үлгерімін бақылау жүйесі</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex h-screen overflow-hidden">
        <!-- БҮЙІРЛІК МӘЗІР -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden md:flex">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-blue-600 p-2 rounded-xl text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                    </div>
                    <span class="text-xl font-bold text-slate-900">EduProgress</span>
                </div>
                <nav class="space-y-1">
                    <a href="#" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-xl font-medium">Басты бет</a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-xl font-medium">Студенттер</a>
                </nav>
            </div>
            <div class="p-6 border-t border-slate-100">
                <p class="text-sm font-semibold text-slate-900">Оқытушы Профилі</p>
            </div>
        </aside>

        <!-- НЕГІЗГІ БЕТ -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
                <h1 class="text-2xl font-bold text-slate-900">Бақылау панелі (Native PHP)</h1>
                <span class="text-sm text-slate-500"><?php echo date('d.m.Y'); ?></span>
            </header>

            <div class="p-8 max-w-7xl mx-auto space-y-8">
                <!-- СТАТИСТИКА -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase">Жалпы Студенттер</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2"><?php echo $stats['total_students']; ?></h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase">Орташа Үлгерім</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2"><?php echo number_format($stats['average_score'], 1); ?>%</h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500 uppercase">Үздік Студенттер</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2"><?php echo $stats['excellent_students']; ?></h3>
                        </div>
                    </div>
                </div>

                <!-- КЕСТЕ -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h3 class="text-lg font-bold text-slate-900">Студенттердің үлгерімі</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                                    <th class="px-6 py-4">Студент аты-жөні</th>
                                    <th class="px-6 py-4">ID нөмірі</th>
                                    <th class="px-6 py-4">Тобы</th>
                                    <th class="px-6 py-4">Пәндері мен Бағалары</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <?php foreach($students as $student): ?>
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-6 py-4 font-semibold text-slate-900"><?php echo $student['name']; ?></td>
                                    <td class="px-6 py-4 text-slate-500">#<?php echo $student['student_id']; ?></td>
                                    <td class="px-6 py-4"><span class="px-2.5 py-1 bg-slate-100 rounded-lg text-xs font-medium"><?php echo $student['group']; ?></span></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <?php foreach($student['grades'] as $grade): ?>
                                                <span class="text-xs px-2 py-1 rounded-md font-medium 
                                                    <?php echo $grade['score'] >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($grade['score'] >= 70 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-rose-50 text-rose-700 border border-rose-200'); ?>">
                                                    <?php echo $grade['subject']; ?>: <strong><?php echo $grade['score']; ?></strong>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>