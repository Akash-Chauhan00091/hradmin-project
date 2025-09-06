<!DOCTYPE html>
<html>

<head>
    <title>Job Details</title>
    <style>
        .watermark {
            position: fixed;
            top: 35%;
            left: 20%; 
            width: 50%;
            opacity: 0.1;
            z-index: -1;
        }

        body {
            position: relative;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 0.8rem;
            color: #333;
            line-height: 1.6;
            margin: 20px;
            background-color: #ffffff;
            /* max-width: 80% !important; */
        }

        .container {
            max-width: 100%;
        }

        h2 {
            text-align: center;
            text-transform: uppercase;
            font-size: 15px;
            letter-spacing: 1px;
            margin-bottom: 5px;
            /* border-bottom: 2px solid #2c3e50; */
            padding-bottom: 2px;
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            /* background-color: #f9f9f9; */
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }


        td {
            padding: 1px 1px;
            vertical-align: top;
            width: 50%;
            font-size: 0.7rem;
        }

        .label {
            font-weight: bold;
            color: #2c3e50;
        }
 
        .section {
            margin-top: 5px;
        }

        .section h4 {
            font-size: 12px;
            margin-bottom: 3px;
            color: #2c3e50;
            padding-bottom: 2px;
        }

        .richtext {
            /* background: #fdfdfd; */
            padding: 1px 1px;
            border-radius: 5px;
            white-space: pre-wrap;
            font-size: 0.7rem;
            line-height: 1.2;
        }

 .table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* Ensures proper wrapping */
    margin-left: 0rem !important;
    padding-left: 0rem !important;
}

.table td, .table th {
    white-space: normal;   /* allows text wrapping */
    word-wrap: break-word; /* breaks long words */
    word-break: break-word;
    vertical-align: top;   /* aligns text to top */
    padding: 3px;
    border: 1px solid rgb(194, 194, 194); 
    padding-left: 10px !important; 
    padding-bottom: 2px !important;
}


.header_table{
    text-align: left !important;
}
.header_table tr th{
    text-align: left !important;
    border: 1px solid rgb(194, 194, 194); 
    padding: 1px !important;
    padding-left: 10px !important; 
    padding-bottom: 2px !important;
}
.header_table tr td{
    text-align: left !important;
    border: 1px solid rgb(194, 194, 194);
    padding: 1px !important;
    padding-left: 10px !important; 
    padding-bottom: 2px !important;
}

        
      
    </style>
</head>

<body>
    <img src="{{ $data['image'] }}" class="watermark" alt="Watermark">
    <div class="container">
        <h2>Job Vacancy Details</h2>

        <table class="header_table">
            <tr>
                <th>Job Title</th>
                <th>CTC</th>
                <th>Location</th>
                <th>Experience</th>
            </tr>
            <tr>
                <td>{{ $data['job_title'] }}</td>
                <td>{{ $data['salary_range'] }}</td>
                <td>{{ $data['location'] }}</td>
                <td>{{ $data['experience_required'] }}</td>
            </tr>
        </table>

        <div class="section">
            {{-- <h4>Job Description</h4> --}}
            <div class="richtext">{!! $data['job_description'] !!}</div>
        </div>

     
    </div>
</body>

</html>
