<?php 
    header('Content-type: application/excel');
    $filename = 'shabu-'. date('mdY') .'.xls';
	header('Content-Disposition: attachment; filename='.$filename);

    $total = 0;
    $totalHectares = 0;
    $totahHrs_st=0;
    $totahHrs_ot=0;
    $totahHrs_nd=0;
    $totahHrs_ndot=0;
    $totahHrs_shol_st=0;
    $totahHrs_shol_ot=0;
    $totahHrs_shol_nd=0;
    $totahHrs_shol_ndot=0;
    $totahHrs_shrd_st=0;
    $totahHrs_shrd_ot=0;
    $totahHrs_shrd_nd=0;
    $totahHrs_shrd_ndot=0;
    $totahHrs_rhol_st=0;
    $totahHrs_rhol_ot=0;
    $totahHrs_rhol_nd=0;
    $totahHrs_rhol_ndot=0;
    $totahHrs_rhrd_st=0;
    $totahHrs_rhrd_ot=0;
    $totahHrs_rhrd_nd=0;
    $totahHrs_rhrd_ndot=0;
    $total_st=0;
    $total_ot=0;
    $total_nd=0;
    $total_ndot=0;
    $total_hc=0;
    

    if($records != 'fail'){
		foreach($records as $record){ 
            $soa = $record->soaNumber;
            $soaDate = $record->soaDate;
            $period= $record->pmy."-".$record->period;
            $preparedBy=$record->preparedBy;
            $preparedPos=$record->preparedByPosition;
            $approvedBy=$record->approvedBy;
            $approvedPos=$record->approvedByPosition;
            $confirmedBy=$record->confirmedBy;
            $confirmedPos=$record->confirmedByPosition;
            break;
        }
    }

    if($company != 'fail'){
        foreach($company as $compinfo){ 
            $companyName= $compinfo->CompanyName;
            $companyAddress= $compinfo->CompanyAddress;
            $tinno= $compinfo->CompanyTINNo;
        }
    
    }

?>
	<html xmlns:x="urn:schemas-microsoft-com:office:excel">
		<head>
		</head>
		<style>
			body {
				font-family: 'Arial Black';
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
				font-size: 90%;
				padding: 5px;
				text-align:center;
				font-style: italic;
            }
            
            td {
                text-align:right;
            }
	
		</style>
		<body>
			<?php if($records != 'fail'): ?>
			<table width="100%">
				<tr>
					<!-- <td style="width:20%;"><img src="http://192.168.1.250/epis/static/img/gsclogo.png" alt="GSC Logo" style="width:8%;"></td> -->
					<td style="width:120%;text-align:left;">
						<h5 style="text-align:center;"><?php echo $companyName; ?></h5>
						<h5 style="text-align:center;"><?php echo $companyAddress; ?></h5>
                        <h5 style="text-align:center;"><?php echo $tinno; ?></h5>
						<br>
					</td>
                  
				</tr>

                <tr>
					
                    <td style="width:120%;text-align:right;">
                        <h5>Statement of Account</h5>
					</td>
				</tr>
                
                <tr>
                   
                    <td style="width:120%;text-align:right;">
                        <h5>SOA No: &nbsp; <?php echo $soa; ?></h5>
                        <h5>SOA Date: &nbsp; &nbsp;  &nbsp; &nbsp;&nbsp;&nbsp; &nbsp; <?php echo $soaDate; ?></h5>
					</td>
                    
				</tr>

                <tr>
                    <td style="width:120%;text-align:left;">
                        <h5>Period Coverage: &nbsp; <?php echo $period; ?></h5>
                    </td>
               </tr>
               <br>
              
			</table>

			<table>
				<thead>
                    
                    <tr>
                        <th colspan="5"></th>
                        <th colspan="20">HOURS RENDERED</th>
                        <th colspan="20">RATES</th>
                        <th colspan="5">AMOUNT</th>
                        <th colspan="1"></th>

                    </tr>

					<tr>
						<th>Activity</th>
                        <th>Field</th>
                        <th>No of Hectares Accomplished</th>
                        <th>GL</th>
                        <th>CC</th>
                        <th>ST</th>
                        <th>OT</th>
                        <th>ND</th>
                        <th>NP OT</th>
                        <th>SHOL</th>
                        <th>SHOL-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>SHRD</th>
                        <th>SHRD-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>RHOL</th>
                        <th>RHOL-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>RHRD</th>
                        <th>RHRD OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>ST</th>
                        <th>OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>SHOL</th>
                        <th>SHOL-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>SHRD</th>
                        <th>SHRD-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>RHOL</th>
                        <th>RHOL-OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>RHRD</th>
                        <th>RHRD OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>ST</th>
                        <th>OT</th>
                        <th>NP</th>
                        <th>NP OT</th>
                        <th>TOTAL</th>
                        <th>HC</th>
					</tr>
				</thead>
				<tbody>
                    <?php foreach($records as $record): ?>
                        <tr>
                            <td style="text-align:left;"><?php echo $record->activity; ?></td>
                            <td><?php echo $record->field; ?></td>
                            <td><?php echo $record->accomplished; ?></td>
                            <td><?php echo $record->gl; ?></td>
                            <td><?php echo $record->cc; ?></td>
                            <td><?php echo $record->rdst; ?></td>
                            <td><?php echo $record->rdot; ?></td>
                            <td><?php echo $record->rdnd; ?></td>
                            <td><?php echo $record->rdndot; ?></td>
                            <td><?php echo $record->sholst; ?></td>
                            <td><?php echo $record->sholot; ?></td>
                            <td><?php echo $record->sholnd; ?></td>
                            <td><?php echo $record->sholndot; ?></td>
                            <td><?php echo $record->shrdst; ?></td>
                            <td><?php echo $record->shrdot; ?></td>
                            <td><?php echo $record->shrdnd; ?></td>
                            <td><?php echo $record->shrdndot; ?></td>
                            <td><?php echo $record->rholst; ?></td>
                            <td><?php echo $record->rholot; ?></td>
                            <td><?php echo $record->rholnd; ?></td>
                            <td><?php echo $record->rholndot; ?></td>
                            <td><?php echo $record->rhrdst; ?></td>
                            <td><?php echo $record->rhrdot; ?></td>
                            <td><?php echo $record->rhrdnd; ?></td>
                            <td><?php echo $record->rhrdndot; ?></td>
                            <td><?php echo $record->rd_st; ?></td>
                            <td><?php echo $record->rd_ot; ?></td>
                            <td><?php echo $record->rd_nd; ?></td>
                            <td><?php echo $record->rd_ndot; ?></td>
                            <td><?php echo $record->shol_st; ?></td>
                            <td><?php echo $record->shol_ot; ?></td>
                            <td><?php echo $record->shol_nd; ?></td>
                            <td><?php echo $record->shol_ndot; ?></td>
                            <td><?php echo $record->shrd_st; ?></td>
                            <td><?php echo $record->shrd_ot; ?></td>
                            <td><?php echo $record->shrd_nd; ?></td>
                            <td><?php echo $record->shrd_ndot; ?></td>
                            <td><?php echo $record->rhol_st; ?></td>
                            <td><?php echo $record->rhol_ot; ?></td>
                            <td><?php echo $record->rhol_nd; ?></td>
                            <td><?php echo $record->rhol_ndot; ?></td>
                            <td><?php echo $record->rhrd_st; ?></td>
                            <td><?php echo $record->rhrd_ot; ?></td>
                            <td><?php echo $record->rhrd_nd; ?></td>
                            <td><?php echo $record->rhrd_ndot; ?></td>
                            <td><?php echo $record->totalst; ?></td>
                            <td><?php echo $record->totalot; ?></td>
                            <td><?php echo $record->totalnd; ?></td>
                            <td><?php echo $record->totalndot; ?></td>
                            <td><?php echo $record->totalAmt; ?></td>
                            <td><?php echo $record->headCount; ?></td>
                        </tr>

                        <?php $totalHectares = $totalHectares + $record->accomplished; ?>
                        <?php $totahHrs_st = $totahHrs_st + $record->rdst; ?>
                        <?php $totahHrs_ot = $totahHrs_ot + $record->rdot; ?>
                        <?php $totahHrs_nd = $totahHrs_nd + $record->rdnd; ?>
                        <?php $totahHrs_ndot = $totahHrs_ndot + $record->rdndot; ?>

                        <?php $totahHrs_shol_st = $totahHrs_shol_st + $record->sholst; ?>
                        <?php $totahHrs_shol_ot = $totahHrs_shol_ot + $record->sholot; ?>
                        <?php $totahHrs_shol_nd = $totahHrs_shol_nd + $record->sholnd; ?>
                        <?php $totahHrs_shol_ndot = $totahHrs_shol_ndot + $record->sholndot; ?>

                        <?php $totahHrs_shrd_st = $totahHrs_shrd_st + $record->shrdst; ?>
                        <?php $totahHrs_shrd_ot = $totahHrs_shrd_ot + $record->shrdot; ?>
                        <?php $totahHrs_shrd_nd = $totahHrs_shrd_nd + $record->shrdnd; ?>
                        <?php $totahHrs_shrd_ndot = $totahHrs_shrd_ndot + $record->shrdndot; ?>

                        <?php $totahHrs_rhol_st = $totahHrs_rhol_st + $record->rholst; ?>
                        <?php $totahHrs_rhol_ot = $totahHrs_rhol_ot + $record->rholot; ?>
                        <?php $totahHrs_rhol_nd = $totahHrs_rhol_nd + $record->rholnd; ?>
                        <?php $totahHrs_rhol_ndot = $totahHrs_rhol_ndot + $record->rholndot; ?>

                        <?php $totahHrs_rhrd_st = $totahHrs_rhrd_st + $record->rhrdst; ?>
                        <?php $totahHrs_rhrd_ot = $totahHrs_rhrd_ot + $record->rhrdot; ?>
                        <?php $totahHrs_rhrd_nd = $totahHrs_rhrd_nd + $record->rhrdnd; ?>
                        <?php $totahHrs_rhrd_ndot = $totahHrs_rhrd_ndot + $record->rhrdndot; ?>

                        <?php $total_st = $total_st + $record->totalst; ?>
                        <?php $total_ot = $total_ot + $record->totalot; ?>
                        <?php $total_nd = $total_nd + $record->totalnd; ?>
                        <?php $total_ndot = $total_ndot + $record->totalndot; ?>
                        <?php $total = $total + $record->totalAmt; ?>

                        <?php $total_hc = $total_hc + $record->headCount; ?>
                    <?php endforeach; ?>

                        <tr>
                            <td colspan="2"></td>
                            <td><?php echo $totalHectares; ?></td>

                            <td colspan="2"></td>
                            <td><?php echo $totahHrs_st; ?></td>
                            <td><?php echo $totahHrs_ot; ?></td>
                            <td><?php echo $totahHrs_nd; ?></td>
                            <td><?php echo $totahHrs_ndot; ?></td>

                            <td><?php echo $totahHrs_shol_st; ?></td>
                            <td><?php echo $totahHrs_shol_ot; ?></td>
                            <td><?php echo $totahHrs_shol_nd; ?></td>
                            <td><?php echo $totahHrs_shol_ndot; ?></td>

                            <td><?php echo $totahHrs_shrd_st; ?></td>
                            <td><?php echo $totahHrs_shrd_ot; ?></td>
                            <td><?php echo $totahHrs_shrd_nd; ?></td>
                            <td><?php echo $totahHrs_shrd_ndot; ?></td>

                            <td><?php echo $totahHrs_rhol_st; ?></td>
                            <td><?php echo $totahHrs_rhol_ot; ?></td>
                            <td><?php echo $totahHrs_rhol_nd; ?></td>
                            <td><?php echo $totahHrs_rhol_ndot; ?></td>

                            <td><?php echo $totahHrs_rhrd_st; ?></td>
                            <td><?php echo $totahHrs_rhrd_ot; ?></td>
                            <td><?php echo $totahHrs_rhrd_nd; ?></td>
                            <td><?php echo $totahHrs_rhrd_ndot; ?></td>

                            <td colspan="20"></td>
                            <td><?php echo $total_st; ?></td>
                            <td><?php echo $total_ot; ?></td>
                            <td><?php echo $total_nd; ?></td>
                            <td><?php echo $total_ndot; ?></td>
                            <td><?php echo $total; ?></td>

                            <td><?php echo $total_hc; ?></td>
                        </tr>
					
				</tbody>
			</table>

            <br>
            <br>
            <br>
            <br>
            <br>

            <table width="100%" >
                <tr>    
                    <td style= "text-align:left; font-size:9px; font-weight:bold; ";>Prepared By:</td>
                    <td style= "text-align:left; font-size:9px; font-weight:bold; ";>Confirmed By:</td>
                    <td style= "text-align:left; font-size:9px; font-weight:bold; ";>Approved By:</td>
                </tr>
                <tr>
                    <td></td>
                </tr>
                <tr>
                    <td style= "text-align:left; font-size:9px;";><?php echo $preparedBy; ?></td>
                    <td style= "text-align:left; font-size:9px;";><?php echo $confirmedBy; ?></td>
                    <td style= "text-align:left; font-size:9px;";><?php echo $approvedBy; ?></td>
                </tr>
                <tr>
                    <td style= "text-align:left; font-size:9px;";><?php echo $preparedPos; ?></td>
                    <td style= "text-align:left; font-size:9px;";><?php echo $confirmedPos; ?></td>
                    <td style= "text-align:left; font-size:9px;";><?php echo $approvedPos; ?></td>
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