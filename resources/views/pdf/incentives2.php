<?php 
    // header('Content-type: application/excel');
    // $filename = 'eNGASBugemco-'. date('mdY') .'.xls';
	// header('Content-Disposition: attachment; filename='.$filename);
	if($records != 'fail'){
		foreach($records as $record){
			$SOANo = $record->SOANo;
			$date = date('F j, Y', strtotime($record->date_created));
			$billedTo = $record->billedTo;
			$Prepared_by = $record->Prepared_by;
			$Prepared_by_desig = $record->Prepared_by_desig;
			break;
		}
	}
	$total = 0;
?>
	<html xmlns:x="urn:schemas-microsoft-com:office:excel">
		<head>
		</head>
		<style>
			body {
				font-family: 'Courier New';
			}

			table {
				border-spacing: -1px;
				border-width:thin;
			}

			td {
				font-size: 100%;
				padding:5px;
				/* border: 1px solid black; */
			}
	
			@page { sheet-size: Legal-L; }
			
			@page {
				margin-top: 1cm;
				margin-bottom: 1cm;
				margin-left: 0.5cm;
				margin-right: 0.5cm;
				odd-footer-name: html_myFooter;
			}
			
			h1.bigsection {
					page-break-before: always;
					page: bigger;
			}

			.main_t td, th{
				border:1px solid black;
			}

			th {
				font-size: 100%;
				padding: 5px;
				text-align:center;
			}
	
		</style>
		<body>
			<?php if($records != 'fail'): ?>
			<table width="100%">
				<tr>
					<td style="width:20%;text-align:center;"><img src="http://192.168.1.250/epis/static/img/gsclogo.png" alt="GSC Logo" style="width:8%;"></td>
					<td style="width:80%;text-align:center;padding-left:-20%;">
						<h3 style="text-align:center;">GENERAL SERVICES MULTIPURPOSE COOPERATIVE</h3>
						<h3 style="text-align:center;">BORJA ROAD, DAMILAG, MANOLO FORTICH, BUKIDNON</h3>
						<h3 style="text-align:center;">NON-VAT Reg. TIN: 441-478-949-000</h3>
						<h3 style="text-align:center;">BOOM HARVEST INCENTIVE TONS (EAST, WEST, NORTH)</h3>
						<br>
						<h2 style="text-align:center;">STATEMENT OF ACCOUNT</h2>
					</td>
				</tr>
			</table>
			<br>
			<table width="100%">
				<tr>
					<td style="width:5%;"></td>
					<td style="width:10%;text-align:right;">Billed To:</td>
					<td style="width:5%;"></td>
					<td style="width:25%;border-bottom:1px solid black;"><?php echo $billedTo; ?></td>
					<td style="width:10%;"></td>
					<td style="width:10%;text-align:right;">Date:</td>
					<td style="width:5%;"></td>
					<td style="width:25%;border-bottom:1px solid black;"><?php echo $date; ?></td>
					<td style="width:5%;"></td>
				</tr>
				<tr>
					<td style="width:5%;"></td>
					<td style="width:10%;text-align:right;">TIN:</td>
					<td style="width:5%;"></td>
					<td style="width:25%;border-bottom:1px solid black;">000-291-799-000</td>
					<td style="width:10%;"></td>
					<td style="width:10%;text-align:right;"></td>
					<td style="width:5%;"></td>
					<td style="width:25%;"></td>
					<td style="width:5%;"></td>
				</tr>
				<tr>
					<td style="width:5%;"></td>
					<td style="width:10%;text-align:right;">Address:</td>
					<td style="width:5%;"></td>
					<td style="width:25%;border-bottom:1px solid black;">Camp Phillips, Bukidnon</td>
					<td style="width:10%;"></td>
					<td style="width:10%;text-align:right;">SOA No:</td>
					<td style="width:5%;"></td>
					<td style="width:25%;border-bottom:1px solid black;"><?php echo $SOANo; ?></td>
					<td style="width:5%;"></td>
				</tr>
			</table>
			<br>
			<br>
			<table width="100%" class="main_t">
				<thead>
					<tr style="background:lightgrey;">
						<th rowspan="2" style="width:15%;padding:20px 0;">NAME</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">DATE PERFORMED</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">GL Account</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">Cost Center</th>
						<th rowspan="2" style="width:7%;padding:20px 0;">MHRS</th>
						<th rowspan="2" style="width:7%;padding:20px 0;"># OF PAX</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">LOCATION</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">Field/ Section</th>
						<th rowspan="2" style="width:7%;padding:20px 0;">CROP TYPE</th>
						<th rowspan="2" style="width:7%;padding:20px 0;">TOTAL TONS</th>
						<th rowspan="2" style="width:7%;padding:20px 0;">BRR</th>
						<th colspan="2" style="padding:20px 0;">INCENTIVE</th>
						<th rowspan="2" style="width:8%;padding:20px 0;">AMOUNT</th>
					</tr>
					<tr>
						<th style="width:8%;background:lightgrey;">TONS</th>
						<th style="width:8%;background:lightgrey;">MHRS/TOTAL TONS</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($records as $record): ?>
					<?php $ExtName = $record->ExtName != "" ? " " . $record->ExtName : ""; ?>
					<?php $MName = $record->MName != "" ?  " " . substr($record->MName, 0, 1) . "." : ""; ?>
					<tr>
						<td><?php echo $record->LName . $ExtName . ", " . $record->FName . $MName; ?></td>
						<td><?php echo $record->Date; ?></td>
						<td><?php echo $record->GL; ?></td>
						<td><?php echo $record->CC; ?></td>
						<td><?php echo $record->mhrs; ?></td>
						<td><?php echo $record->no_pax; ?></td>
						<td><?php echo $record->location; ?></td>
						<td><?php echo $record->field_section; ?></td>
						<td><?php echo $record->crop_type; ?></td>
						<td><?php echo $record->total_tons; ?></td>
						<td><?php echo number_format((float)$record->brr, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$record->incentive_tons, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$record->incentive_total_tons, 2, '.', ','); ?></td>
						<td><?php echo number_format((float)$record->subAmount, 2, '.', ','); ?></td>
					</tr>
					<?php $total = $total + $record->subAmount; ?>
					<?php endforeach; ?>
					<tr>
						<td colspan="10" style="border-top:none;"></td>
						<td colspan="3" style="border-top:none;">TOTAL AMOUNT DUE</td>
						<td><?php echo number_format((float)$total, 2, '.', ','); ?></td>
					</tr>
				</tbody>
			</table>
			<br>
			<br>
			<br>
			<br>
			<table width="100%">
				<tr>
					<td style="width:20%;">Prepared By</td>
					<td style="width:5%;"></td>
					<td style="width:20%;">Noted By</td>
					<td style="width:5%;"></td>
					<td style="width:20%;">Checked By</td>
					<td style="width:5%;"></td>
					<td style="width:20%;">Approved By</td>
				</tr>
				<tr>
					<td style="width:20%;"></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"></td>
				</tr>
				<tr>
					<td style="width:20%;border-bottom:1px solid black;"><?php echo $Prepared_by; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;border-bottom:1px solid black;"><?php echo $Noted_by; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;border-bottom:1px solid black;"><?php echo $Checked_by; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;border-bottom:1px solid black;"><?php echo $Approved_by; ?></td>
				</tr>
				<tr>
					<td style="width:20%;"><?php echo $Prepared_by_desig; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"><?php echo $Noted_by_desig; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"><?php echo $Checked_by_desig; ?></td>
					<td style="width:5%;"></td>
					<td style="width:20%;"><?php echo $Approved_by_desig; ?></td>
				</tr>
			</table>
			<?php else: ?>
			NO DATA FOUND...
			<?php endif; ?>
			<!-- footer -->
			<htmlpagefooter name="myFooter" class="footer" style="display:none">
				<div style="text-align: center;font-weight:bold;font-size:90%;">
					<!-- Page {PAGENO} of {nbpg} -->
				</div>
			</htmlpagefooter>
		</body>
	</html>