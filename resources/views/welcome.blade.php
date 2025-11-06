<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frame Layout</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px;">

    <!-- First Frame -->
    <table border="1" width="100%" cellspacing="0" cellpadding="10" style="border-collapse: collapse;">
        <tr bgcolor="#F97316">
            <td colspan="3" align="center" style="color: white; font-weight: bold;">
                First Frame: Name and Address <br>
                Nama: <b>Pramadhan Dwiki</b><br>
                Alamat: <b>Mercu Buana</b>
            </td>
        </tr>

        <!-- Second & Third Frame -->
        <tr bgcolor="#FFE4D6">
            <td width="50%" valign="top" align="center">
                <b>Second Frame</b><br>
                <p>Bulleted list of qualifications:</p>
                <ul style="text-align: left; display: inline-block;">
                    <li>HTML, CSS, JavaScript</li>
                    <li>Bootstrap Framework</li>
                    <li>Laravel & PHP</li>
                    <li>Database MySQL</li>
                </ul>
            </td>
            <td colspan="2" valign="top" align="center">
                <b>Third Frame</b><br>
                <p>Links to favourite sites:</p>
                <a href="https://www.google.com" target="_blank">
                <a href="https://www.github.com" target="_blank">
                <a href="https://getbootstrap.com" target="_blank">
                <a href="https://laravel.com" target="_blank">
            </td>
        </tr>

        <!-- Fourth, Fifth, Sixth Frame -->
        <tr bgcolor="#FFE4D6">
            <td valign="top" align="center">
                <b>Fourth Frame</b><br>
                <marquee behavior="scroll" direction="left" scrollamount="4" width="90%">
                    Selamat datang di halaman latihan HTML sederhana! 
                    Belajar membuat layout tabel tanpa CSS eksternal. 🚀
                </marquee>
            </td>
            <td valign="top" align="center">
                <b>Fifth Frame</b><br>
                <p style="color: red; font-weight: bold;">
                    ⚠ Jangan lupa submit tugas tepat waktu!<br>
                    Selalu periksa kembali hasil pekerjaanmu.<br>
                    Konsistensi adalah kunci keberhasilan 💪
                </p>
            </td>
            <td valign="top" align="center">
                <b>Sixth Frame</b><br>
                <img src="images/Cuplikan layar 2025-11-01 164016.png" 
                     alt="Image" width="200" height="120" 
                     style="border-radius: 10px;">
            </td>
        </tr>
    </table>

    <!-- Navigasi -->
    <div style="margin-top: 20px; display: flex; justify-content: space-between;">
        <a href="index.html" style="text-decoration: none; color: gray;">← Previous</a>
        <a href="page2.html" style="text-decoration: none; background-color: orange; color: white; padding: 5px 10px; border-radius: 5px;">Next →</a>
    </div>

</body>
</html>