<?php 
    // header('Content-type: application/excel');
    // $filename = 'eNGASBugemco-'. date('mdY') .'.xls';
	// header('Content-Disposition: attachment; filename='.$filename);
	if($records != 'fail'){
		foreach($records as $record){
			$P_Status = $record->P_Status;
			break;
		}
		$total = 0;
		$total_b = 0;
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

			.padding-none {
				padding:none;
			}
	
			@page { sheet-size: Legal; }
			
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
				font-size: 90%;
				padding: 5px;
				text-align:center;
				font-style: italic;
			}
	
		</style>
		<body>
			<?php if($records != 'fail'): ?>
			<table width="100%">
				<tr>
					<td style="width:20%;"><img src="http://192.168.1.250/epis/static/img/gsclogo.png" alt="GSC Logo" style="width:8%;"></td>
					<td style="width:80%;text-align:center;padding-left:-20%;">
						<h1 style="text-align:center;">GENERAL SERVICES MULTIPURPOSE COOPERATIVE</h1>
						<h4 style="text-align:center;">BORJA ROAD, DAMILAG, MANOLO FORTICH, BUKIDNON</h4>
						<h3 style="text-align:center;text-decoration:underline;">PAID/ UNPAID SOA REPORT</h3>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="text-align:right;"><br><br>Date Period: <b><?php echo $date_from . " - " . $date_to; ?></b></td>
				</tr>
			</table>
			<table width="100%" class="main_t">
				<thead>
					<tr>
						<th style="width:10%;padding:20px 0;">SOA #</th>
						<th style="width:10%;padding:20px 0;">Billed Date</th>
						<th style="width:10%;padding:20px 0;">Billed Amount</th>
						<th style="width:10%;padding:20px 0;">Balance</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="4" style="font-weight:bold;"><?php echo $P_Status; ?></td>
					</tr>
					<?php foreach($records as $record): ?>
					<?php if($record->P_Status != $P_Status): ?>
						<tr>
							<td colspan="2" style="text-align:right;color:red;border:none;font-weight:bold;">TOTAL</td>
							<td style="text-align:right;border-bottom:3px double black;"><?php echo number_format((float)$total, 2, '.', ','); ?></td>
							<td style="text-align:right;border-bottom:3px double black;"><?php echo $P_Status == 'UNPAID' ? number_format((float)$total_b, 2, '.', ',') : "-"; ?></td>
						</tr>
						<tr>
							<td colspan="4" style="font-weight:bold;"><?php echo $record->P_Status; ?></td>
						</tr>
						<?php $P_Status = $record->P_Status; ?>
						<?php $total = 0; $total_b = 0; ?>
					<?php endif; ?>
					<tr>
						<td style="text-align:center;"><?php echo $record->SOANo; ?></td>
						<td style="text-align:center;"><?php echo date("F j, Y", strtotime($record->Date)); ?></td>
						<td style="text-align:right;"><?php echo number_format((float)$record->TotalAmount, 2, '.', ','); ?></td>
						<td style="text-align:right;"><?php echo $record->P_Status == 'UNPAID' ? number_format((float)$record->Balance, 2, '.', ',') : "-"; ?></td>
					</tr>
					<?php $total = $total + $record->TotalAmount; ?>
					<?php $total_b = $total_b + $record->Balance; ?>
					<?php endforeach; ?>
					<tr>
						<td colspan="2" style="text-align:right;color:red;border:none;font-weight:bold;">TOTAL</td>
						<td style="text-align:right;border-bottom:3px double black;"><?php echo number_format((float)$total, 2, '.', ','); ?></td>
						<td style="text-align:right;border-bottom:3px double black;"><?php echo $P_Status == 'UNPAID' ? number_format((float)$total_b, 2, '.', ',') : "-"; ?></td>
					</tr>
				</tbody>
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