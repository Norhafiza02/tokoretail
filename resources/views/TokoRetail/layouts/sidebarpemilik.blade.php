<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="/css/pemilik.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>

    <title>Toko Pak Ja'far</title>
</head>
<body>
    <style type="text/css">
        i.size{
        font-size: 150px;
        }
    </style>

    <?php
    $date = date("Y-m-d");
    list($year, $month, $day) 
          = explode("-", date('y-m-d'));
    $result = $year.'-'.$month.'-'.$day;
  
    
    $stock = \DB::select("SELECT * from barang where stok < 3 ");
    // $exp = \DB::select("SELECT * from barang where tgl_kedaluwarsa <= '$result'");
    $exp = \DB::select("SELECT * from barang where (DATEDIFF( tgl_kedaluwarsa, '$date') <= 30) AND (MONTH(tgl_kedaluwarsa)-'$month' >=-1) ");
    $total = count($stock) + count($exp);
    ?>
    <div class="container">
        <center>
            <img src="http://localhost:8000/img/logo.png" width="195px" height="195px" class="logo">
            <br>
        </center> 

        <table class="table table-borderless ">
            <tbody>
                <tr>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/persediaan"><img src="http://localhost:8000/img/persediaan.png" class="persediaan1" alt=""></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/masuk"><img src="http://localhost:8000/img/masuk.png" class="persediaan2" alt=""></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/keluar"><img src="http://localhost:8000/img/keluar.png" class="persediaan3" alt=""></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/pemberitahuan"><i class="fa fa-bell size"></i><span class="notification">{{$total}}</span></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/logout"><img src="http://localhost:8000/img/logout.png" class="persediaan4" alt=""></a>
                    </td>
                </tr>
                <tr>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/persediaan"><button type="button" class="btn btn-light">Persediaan Barang</button></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/masuk"><button type="button" class="btn btn-light">Barang Masuk</button></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/keluar"><button type="button" class="btn btn-light">Barang Keluar</button></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/pemilik/pemberitahuan"><button type="button" class="btn btn-light">Pemberitahuan</button></a>
                    </td>
                    <td align=center>
                        <a class="nav-link" href="/logout"><button type="button" class="btn btn-light">Logout</button></a>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- <table class="table table-borderless">
            <tr>
            <td align=center><img src="http://localhost:8000/img/logout.png" class="persediaan4" alt=""></td>
            </tr>
            <tr>
            <td align=center><button type="button" class="btn btn-light">Logout</button></td>
            </tr>
        </table> -->
        <br>
    </div>
</body>
</html>