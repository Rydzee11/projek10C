<!DOCTYPE html>
<html>

<head>
    <title>Form Data (POST) - Modern</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Lexend:wght@100..900&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Outfit:wght@100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Saira:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

<body>
    <div class="card">
        <h2>Form Input Data Mahasiswa</h2>
        <p>Silahkan Isi Data Anda di Bawah Ini Dengan Benar!</p>

        <form id="myForm" action="proses_post_sanitasi.php" method="POST">

            <label>NIM</label>
            <input type="text" name="nim" id="nim" maxlength="14" placeholder="A00.0000.00000">

            <label>Nama</label>
            <input type="text" name="nama" id="nama" maxlength="50">

            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir">

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir">

            <label>Nomor HP</label>
            <input type="number" name="nomor_hp" id="nomor_hp" maxlength="13">

            <label>Umur</label>
            <input type="number" name="umur" id="umur">

            <label>Tinggi Badan</label>
            <input type="number" name="tinggi_badan" id="tinggi_badan">

            <label>Berat Badan</label>
            <input type="number" name="berat_badan" id="berat_badan">

            <label>Alamat</label>
            <textarea name="alamat" id="alamat" rows="3"></textarea>

            <label>Kota</label>
            <select name="kota" id="kota">
                <option value="">Pilih Kota</option>
                <option>Semarang</option>
                <option>Solo</option>
                <option>Salatiga</option>
                <option>Kudus</option>
                <option>Pekalongan</option>
            </select>

            <label>Jenis Kelamin</label>
            <div class="group-inline">
                <input type="radio" name="jk" value="lakilaki"> Laki-laki
                <input type="radio" name="jk" value="perempuan"> Perempuan
            </div>

            <label>Email</label>
            <input type="email" name="email" id="email" maxlength="30">

            <label>Status</label>
            <div class="group-inline">
                <input type="radio" name="status" value="kawin"> Kawin
                <input type="radio" name="status" value="belum_kawin"> Belum Kawin
            </div>

            <label>Hobi</label>
            <div class="group-inline">
                <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
                <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
                <input type="checkbox" name="hobi[]" value="Menonton-film"> Menonton Film
                <input type="checkbox" name="hobi[]" value="Musik"> Musik
                <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
            </div>

            <input type="submit" value="Kirim">

        </form>
    </div>

    <script>
        document.getElementById("nim").addEventListener("input", function () {
            this.value = this.value.replace(/[^A-Za-z0-9.]/g, "");
        });

        document.getElementById("myForm").addEventListener("submit", function (e) {
            let pesan = "";
            let required = ["nim", "nama", "tempat_lahir", "tanggal_lahir", "nomor_hp", "umur", "tinggi_badan", "berat_badan", "alamat", "kota", "email"];

            // Reset error visual
            required.forEach(id => {
                document.getElementById(id).classList.remove("error-field");
            });

            // Validasi umum
            required.forEach(id => {
                let val = document.getElementById(id).value.trim();
                if (val === "") {
                    pesan += `${id.replace("_", " ")} wajib diisi\n`;
                    document.getElementById(id).classList.add("error-field");
                }
            });

            // Validasi nama
            let nama = document.getElementById("nama").value.trim();
            if (nama !== "" && !/^[A-Za-z\s]+$/.test(nama)) {
                pesan += "Nama hanya boleh huruf\n";
                document.getElementById("nama").classList.add("error-field");
            }

            // Validasi angka
            let umur = document.getElementById("umur").value.trim();
            if (umur !== "" && !/^[0-9]+$/.test(umur)) {
                pesan += "Umur hanya boleh angka\n";
                document.getElementById("umur").classList.add("error-field");
            }

            let nomor_hp = document.getElementById("nomor_hp").value.trim();
            if (nomor_hp !== "" && !/^[0-9]+$/.test(nomor_hp)) {
                pesan += "Nomor HP hanya boleh angka\n";
                document.getElementById("nomor_hp").classList.add("error-field");
            }

            // Radio & checkbox
            if (!document.querySelector('input[name="jk"]:checked'))
                pesan += "Pilih jenis kelamin\n";

            if (!document.querySelector('input[name="status"]:checked'))
                pesan += "Pilih status\n";

            if (!document.querySelector('input[name="hobi[]"]:checked'))
                pesan += "Pilih minimal satu hobi\n";

            if (pesan !== "") {
                alert("PERBAIKI KESALAHAN BERIKUT:\n" + pesan);
                e.preventDefault();
            }
        });
    </script>

</body>

</html>