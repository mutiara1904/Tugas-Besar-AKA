<!DOCTYPE html>
<html>
<head>
    <title>Analisis Efisiensi Pencarian Data</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container py-5">

    <h1 class="text-center fw-bold mb-4">
        Analisis Linear & Binary Search <br>
        <span style="font-size:22px;">(Multi Dataset)</span>
    </h1>

    <div class="glass-card mt-4">

        <!-- FORM INPUT -->
        <form id="formSearch">
            <label class="fw-bold">Nilai Target Yang Dicari:</label>
            <input type="number" id="target" class="form-control mt-2" placeholder="Contoh: 75" required>

            <button class="btn-custom mt-3">Jalankan Analisis</button>
        </form>

        <hr class="mt-4 mb-4">

        <div id="result"></div>

        <canvas id="chartTime" class="mt-4"></canvas>

    </div>

</div>

<script>
// PROSES SAAT TOMBOL DIKLIK
document.getElementById("formSearch").addEventListener("submit", function(e) {
    e.preventDefault();

    const target = document.getElementById("target").value;

    fetch("search.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "target=" + target
    })
    .then(res => res.json())
    .then(data => {

        // TABEL HASIL
        let html = `
            <h4 class="fw-bold text-center">Hasil Perbandingan Waktu</h4>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Ukuran Dataset</th>
                        <th>Linear Search (detik)</th>
                        <th>Binary Search (detik)</th>
                    </tr>
                </thead>
                <tbody>
        `;

        for (let i = 0; i < data.sizes.length; i++) {
            html += `
                <tr>
                    <td>${data.sizes[i]}</td>
                    <td>${data.linear[i]}</td>
                    <td>${data.binary[i]}</td>
                </tr>
            `;
        }

        html += "</tbody></table>";
        document.getElementById("result").innerHTML = html;

        // GRAFIK GARIS MULTI DATASET
        new Chart(document.getElementById("chartTime"), {
            type: "line",
            data: {
                labels: data.sizes,
                datasets: [
                    {
                        label: "Linear Search (detik)",
                        data: data.linear,
                        borderWidth: 3,
                        borderColor: "#ff5252",
                        backgroundColor: "#ff8a80",
                        tension: 0.4
                    },
                    {
                        label: "Binary Search (detik)",
                        data: data.binary,
                        borderWidth: 3,
                        borderColor: "#00e676",
                        backgroundColor: "#69f0ae",
                        tension: 0.4
                    }
                ]
            },
            options: {
                plugins: {
                    legend: {
                        labels: { color: "white", font: { size: 14 }}
                    }
                },
                scales: {
                    x: { ticks: { color: "white" }},
                    y: { ticks: { color: "white" }}
                }
            }
        });
    });
});
</script>

</body>
</html>
