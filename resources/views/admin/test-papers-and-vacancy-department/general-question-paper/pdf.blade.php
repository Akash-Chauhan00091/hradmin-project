<!DOCTYPE html>
<html>

<head>
    <title>General Question Paper</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }

        .container {
            width: 100%;
        }

        h2 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 10px;
        }

        .section h4 {
            margin-bottom: 8px;
            border-bottom: 1px solid #a2a2a2;
            padding-bottom: 5px;
        }

     
        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .col {
            width: 60%;
            padding: 5px 10px;
        }

        .label {
            font-weight: bold;
        }

        .richtext {
            white-space: pre-wrap;
        }

        table {
            border-collapse: collapse;
        }

        td {
            padding: 5px;
            vertical-align: top;
        }
        .part_1_section {
            margin-bottom: 40rem !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>General Question Paper ({{ $data['general_question_paper_code'] ?? '' }})</h2>
        <div class="section ">
            <div class="section">
                <h4>Question Paper - General Knowledge/Aptitude <br> Part 1 [Multiple Choice Questions] </h4>
                <ul>
                    <li>All Questions are compulsory, Tick the correct answer </li>
                    <li>Questions related to Aptitude, Reasoning, Skills & General Knowledge.</li>
                    <li>Time: 15 Minutes</li>
                </ul>


                @for ($i = 1; $i <= 25; $i++)
                    @php
                        $question = $data["set_1_question_$i"] ?? null;
                        $opt1 = $data["set_1_question_{$i}_ans_1"] ?? null;
                        $opt2 = $data["set_1_question_{$i}_ans_2"] ?? null;
                        $opt3 = $data["set_1_question_{$i}_ans_3"] ?? null;
                        $opt4 = $data["set_1_question_{$i}_ans_4"] ?? null;
                    @endphp

                    @if ($question)
                        <div class="section" style="margin-top: 15px;">
                            <div class="label">Q{{ $i }}: {{ $question }}</div>

                            <table width="100%" style="margin-top: 5px; font-size: 12px;">
                                <tr>
                                    <td width="50%"><strong>A.</strong> {{ $opt1 }}</td>
                                    <td width="50%"><strong>B.</strong> {{ $opt2 }}</td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>C.</strong> {{ $opt3 }}</td>
                                    <td width="50%"><strong>D.</strong> {{ $opt4 }}</td>
                                </tr>
                            </table>
                        </div>
                    @endif
                @endfor
            </div>
            <div class="section">
                <h4>Question Paper <br> Part 2 [Writing Section] </h4>
                <ul>
                    <li>Max 150 Words</li>
                    <li>Time: 10 Minutes</li>
                </ul>


                @for ($i = 1; $i <= 25; $i++)
                    @php
                        $question = $data["set_2_question_$i"] ?? null;
                        $opt1 = $data["set_2_question_{$i}_ans_1"] ?? null;
                        $opt2 = $data["set_2_question_{$i}_ans_2"] ?? null;
                    @endphp

                    @if ($question)
                        <div class="section" style="margin-top: 15px;">
                            <div class="label">Q{{ $i }}: {{ $question }}</div>

                            <table width="100%" style="margin-top: 5px; font-size: 12px;">
                                <tr>
                                    <td width="50%"><strong>A.</strong> {{ $opt1 }}</td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>B.</strong> {{ $opt2 }}</td>
                                </tr>
                            </table>
                        </div>
                    @endif
                @endfor
            </div>


        </div>
</body>

</html>
