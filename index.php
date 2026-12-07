<!DOCTYPE html>
<html>
<head>
    <title>Borang Permohonan Kelab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card">
        <div class="card-header bg-primary text-white text-center">
            <h2>BORANG PERMOHONAN KEAHLIAN KELAB</h2>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <label>Nama Penuh</label>
                <input type="text" name="nama" class="form-control mb-3" required>

                <label>No Kad Pengenalan</label>
                <input type="text" name="ic" class="form-control mb-3" required>

                <label>Jantina</label>
                <select name="jantina" class="form-select mb-3" required>
                    <option value="">Pilih Jantina</option>
                    <option>Lelaki</option>
                    <option>Perempuan</option>
                </select>

                <label>Tarikh Lahir</label>
                <input type="date" name="tarikh" class="form-control mb-3" required>

                <label>No Telefon</label>
                <input type="text" name="telefon" class="form-control mb-3" required>

                <label>Email</label>
                <input type="email" name="email" class="form-control mb-3" required>

                <label>Alamat</label>
                <textarea name="alamat" class="form-control mb-3" required></textarea>

                <label>Pilihan Kelab</label>
                <select name="kelab" class="form-select mb-3" required>
                    <option value="">Pilih Kelab</option>
                    <option>Kelab Komputer</option>
                    <option>Kelab Sukan</option>
                    <option>Kelab Seni</option>
                    <option>Kelab Kebudayaan</option>
                </select>

                <label>Sebab Memohon</label>
                <textarea name="sebab" class="form-control mb-3" required></textarea>

                <button type="submit" name="submit" class="btn btn-primary">
                    Hantar Permohonan
                </button>

                <button type="reset" class="btn btn-secondary">
                    Reset
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>