<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Otomisasi Hidroponik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body>
    <?php include './component/header.php' ?>
    <?php include './component/sidebar.php' ?>
    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">
            <div class="relative overflow-x-auto">
                <table id="dataTable" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                No
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Ketinggian Air
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Status Pompa
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Timestamp
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script>
        async function fetchData() {
            try {
                const response = await fetch('http://172.20.10.6/api_pemdas/controller/get_data.php');
                const data = await response.json();

                const table = $('#dataTable').DataTable();

                // Simpan halaman, pencarian, dan pengurutan
                const currentPage = table.page();
                const currentSearch = table.search();
                const currentOrder = table.order();

                table.clear(); // Bersihkan tabel tanpa mengubah state lainnya

                let nomor = 1;
                data.forEach(row => {
                    const status = row.status == 1 ?
                        '<span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Pompa Menyala</span>' :
                        '<span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Pompa Mati</span>';

                    table.row.add([
                        nomor,
                        row.jarak,
                        status,
                        row.timestamp
                    ]);
                    nomor++;
                });

                table.draw(false);
                table.page(currentPage).draw(false);
                table.search(currentSearch).draw(false);
                table.order(currentOrder).draw(false);
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        }

        $(document).ready(function() {
            $('#dataTable').DataTable({
                responsive: true,
                language: {
                    lengthMenu: `Tampilkan <select>
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select> data`,
                    search: "Cari Data",
                    searchPlaceholder: "Cari...",
                    info: "Menampilkan _START_ hingga _END_ dari total _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Selanjutnya"
                    }
                }
            });

            // Jalankan fetchData setiap 2 detik
            setInterval(fetchData, 2000);

            // Panggil sekali saat pertama kali dimuat
            fetchData();
        });
    </script>
</body>

</html>