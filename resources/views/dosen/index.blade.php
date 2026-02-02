<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen Fakultas</title>
    <style>
        * {
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh; 
            display: grid;     
            place-items: center; 
            font-family: 'Times New Roman';
        }

        .card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            width: 100%;
            max-width: 900px; 
            margin: 20px;    
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #333;
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }

        .table-container {
            overflow-x: auto; 
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            overflow: hidden;
        }

        thead {
            background: #4A00E0;
            color: white;
        }

        th {
            padding: 18px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center; 
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: #444;
            font-size: 15px;
            vertical-align: middle;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .aktif {
            background-color: #e0fbf0;
            color: #2da44e;
            border: 1px solid #cbf4dd;
        }
        
        .cuti {
            background-color: #ffebe9;
            color: #cf222e;
            border: 1px solid #fucncn;
        }

    </style>
</head>
<body>

    <div class="card">
        <div class="card-header">
            <h1>Data Dosen</h1>
            <p class="subtitle">Fakultas Ilmu Komputer</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40%; text-align: left; padding-left: 30px;">Nama Dosen</th> <th style="width: 35%;">Mata Kuliah</th> <th style="width: 25%;">Status</th> </tr>
                </thead>
                <tbody>
                    @foreach ($dosen as $d)
                    <tr>
                        <td style="font-weight: 600; color: #2c3e50; text-align: left; padding-left: 30px;">
                            {{ $d['nama'] }}
                        </td>
                        
                        <td style="text-align: center;">
                            {{ $d['matkul'] }}
                        </td>
                        
                        <td style="text-align: center;">
                            <span class="status-badge {{ $d['status'] == 'Aktif' ? 'aktif' : 'cuti' }}">
                                {{ $d['status'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>