    @php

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

    @endphp

    <table>
    <thead>
        @foreach($company as $compinfo)
                <tr>
                    <th>
                        <h5> {{ $compinfo->CompanyName }} </h5>
                    </th>
                </tr>    
                <tr>          
                    <td  colspan="1">
                        <h5> {{ $compinfo->CompanyAddress }} </h5>
                    </td>
                    <td colspan="43" style="text-align:right;">
                        <h5>Statement of Account</h5>
                    </td>
                </tr>

                <tr>
                    <td >
                        <h5>{{ $compinfo->CompanyTINNo }} </h5>
                    </td>
                   
                </tr>
                @endforeach
    
            
                @foreach ($records as $record)

                    <tr>
                    
                        <td  colspan="44" style="text-align:right;">
                            <h5 >SOA No:  {{ $record->soaNumber}} </h5>
                        </td>
                    </tr>
                

                    <tr>
                        <td colspan="1">
                            <h5>Period Coverage: {{ $record->pmy."-".$record->period}}</h5>
                        </td>
                
                        <td colspan="43" style="text-align:right;">
                            <h5>SOA Date:{{ $record->soaDate}}</h5>
                        </td>
                    </tr>

                    <tr>
                    </tr>


                    @break
                @endforeach
    </thead>
    <tbody>
   
            
    
            <table>
				<thead>
                    <tr></tr>
                    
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
                     @foreach($records as $record)
                        <tr>
                            <td style="text-align:left;"> {{ $record->activity }} </td>
                            <td>{{ $record->field }} </td>
                            <td>{{ $record->accomplished }} </td>
                            <td>{{ $record->gl }} </td>
                            <td>{{ $record->cc }} </td>
                            <td>{{  $record->rdst }}</td>
                            <td>{{ $record->rdot }} </td>
                            <td>{{ $record->rdnd }} </td>
                            <td>{{ $record->rdndot }}</td>
                            <td>{{ $record->sholst }}</td>
                            <td>{{ $record->sholot}} </td>
                            <td>{{$record->sholnd}} </td>
                            <td>{{$record->sholndot}} </td>
                            <td>{{ $record->shrdst }}</td>
                            <td>{{ $record->shrdot }}</td>
                            <td>{{ $record->shrdnd }}</td>
                            <td>{{ $record->shrdndot }}</td>
                            <td>{{ $record->rholst }}</td>
                            <td>{{ $record->rholot }}</td>
                            <td>{{ $record->rholnd }}</td>
                            <td>{{ $record->rholndot }}</td>
                            <td>{{ $record->rhrdst }}</td>
                            <td>{{ $record->rhrdot }}</td>
                            <td>{{ $record->rhrdnd }}</td>
                            <td>{{ $record->rhrdndot }}</td>
                            <td>{{ $record->rd_st }}</td>
                            <td>{{ $record->rd_ot }}</td>
                            <td>{{ $record->rd_nd }}</td>
                            <td>{{ $record->rd_ndot }}</td>
                            <td>{{ $record->shol_st }}</td>
                            <td>{{ $record->shol_ot }}</td>
                            <td>{{ $record->shol_nd }}</td>
                            <td>{{ $record->shol_ndot }}</td>
                            <td>{{ $record->shrd_st }}</td>
                            <td>{{ $record->shrd_ot }}</td>
                            <td>{{ $record->shrd_nd }}</td>
                            <td>{{ $record->shrd_ndot }}</td>
                            <td>{{ $record->rhol_st }}</td>
                            <td>{{ $record->rhol_ot }}</td>
                            <td>{{ $record->rhol_nd }}</td>
                            <td>{{ $record->rhol_ndot }}</td>
                            <td>{{ $record->rhrd_st }}</td>
                            <td>{{ $record->rhrd_ot }}</td>
                            <td>{{ $record->rhrd_nd }}</td>
                            <td>{{ $record->rhrd_ndot }}</td>
                            <td>{{ $record->totalst }}</td>
                            <td>{{ $record->totalot }}</td>
                            <td>{{ $record->totalnd }}</td>
                            <td>{{ $record->totalndot }}</td>
                            <td>{{ $record->totalAmt }}</td>
                            <td>{{ $record->headCount }}</td>
                        </tr >

                        {{ $totalHectares = $totalHectares + $record->accomplished}}
                        {{ $totahHrs_st = $totahHrs_st + $record->rdst}}
                        {{ $totahHrs_ot = $totahHrs_ot + $record->rdot}}
                        {{ $totahHrs_nd = $totahHrs_nd + $record->rdnd}}
                        {{ $totahHrs_ndot = $totahHrs_ndot + $record->rdndot}}

                        {{ $totahHrs_shol_st = $totahHrs_shol_st + $record->sholst}}
                        {{ $totahHrs_shol_ot = $totahHrs_shol_ot + $record->sholot}}
                        {{ $totahHrs_shol_nd = $totahHrs_shol_nd + $record->sholnd}}
                        {{ $totahHrs_shol_ndot = $totahHrs_shol_ndot + $record->sholndot}}

                        {{ $totahHrs_shrd_st = $totahHrs_shrd_st + $record->shrdst}}
                        {{ $totahHrs_shrd_ot = $totahHrs_shrd_ot + $record->shrdot}}
                        {{ $totahHrs_shrd_nd = $totahHrs_shrd_nd + $record->shrdnd}}
                        {{ $totahHrs_shrd_ndot = $totahHrs_shrd_ndot + $record->shrdndot}}

                        {{ $totahHrs_rhol_st = $totahHrs_rhol_st + $record->rholst}}
                        {{ $totahHrs_rhol_ot = $totahHrs_rhol_ot + $record->rholot}}
                        {{ $totahHrs_rhol_nd = $totahHrs_rhol_nd + $record->rholnd}}
                        {{ $totahHrs_rhol_ndot = $totahHrs_rhol_ndot + $record->rholndot}}

                        {{ $totahHrs_rhrd_st = $totahHrs_rhrd_st + $record->rhrdst}}
                        {{ $totahHrs_rhrd_ot = $totahHrs_rhrd_ot + $record->rhrdot}}
                        {{ $totahHrs_rhrd_nd = $totahHrs_rhrd_nd + $record->rhrdnd}}
                        {{ $totahHrs_rhrd_ndot = $totahHrs_rhrd_ndot + $record->rhrdndot}}

                        {{ $total_st = $total_st + $record->totalst}}
                        {{ $total_ot = $total_ot + $record->totalot}}
                        {{ $total_nd = $total_nd + $record->totalnd}}
                        {{ $total_ndot = $total_ndot + $record->totalndot}}
                        {{ $total = $total + $record->totalAmt}}

                        {{ $total_hc = $total_hc + $record->headCount}}
                    @endforeach

                    <tr>
                            <td colspan="2"></td>
                            <td>{{ $totalHectares}}</td>

                            <td colspan="2"></td>
                            <td>{{ $totahHrs_st}}</td>
                            <td>{{ $totahHrs_ot}}</td>
                            <td>{{ $totahHrs_nd}}</td>
                            <td>{{ $totahHrs_ndot}}</td>

                            <td>{{ $totahHrs_shol_st}}</td>
                            <td>{{ $totahHrs_shol_ot}}</td>
                            <td>{{ $totahHrs_shol_nd}}</td>
                            <td>{{ $totahHrs_shol_ndot}}</td>

                            <td>{{ $totahHrs_shrd_st}}</td>
                            <td>{{ $totahHrs_shrd_ot}}</td>
                            <td>{{ $totahHrs_shrd_nd}}</td>
                            <td>{{ $totahHrs_shrd_ndot}}</td>

                            <td>{{ $totahHrs_rhol_st}}</td>
                            <td>{{ $totahHrs_rhol_ot}}</td>
                            <td>{{ $totahHrs_rhol_nd}}</td>
                            <td>{{ $totahHrs_rhol_ndot}}</td>

                            <td>{{ $totahHrs_rhrd_st}}</td>
                            <td>{{ $totahHrs_rhrd_ot}}</td>
                            <td>{{ $totahHrs_rhrd_nd}}</td>
                            <td>{{ $totahHrs_rhrd_ndot}}</td>

                            <td colspan="20"></td>
                            <td>{{ $total_st}}</td>
                            <td>{{ $total_ot}}</td>
                            <td>{{ $total_nd}}</td>
                            <td>{{ $total_ndot}}</td>
                            <td>{{ $total}}</td>

                            <td>{{ $total_hc}}</td>
                        </tr>

            </tbody>

            <tfoot>
                @foreach($records as $record)
                            <tr></tr>
                            <tr></tr>
                            <tr></tr>
                            <tr>
                                <td colspan="13">
                                    <h3>Prepared By:</h3>
                                </td>
                                <td colspan="25">
                                    <h3>Confirmed By:</h3>
                                </td>
                                <td>
                                    <h3>Approved By:</h3>
                                </td>
                            </tr>   
                                

                            <tr>
                                <td colspan="13">
                                    <h3><h5>{{$record->preparedBy}}</h5></h3>
                                </td>
                                <td colspan="25">
                                    <h3><h5>{{$record->confirmedBy}}</h5></h3>
                                </td>

                                <td>
                                    <h3><h5>{{$record->approvedBy}}</h5></h3>
                                </td>

                            </tr>

                            <tr>
                                <td colspan="13">
                                    <h3><h5>{{$record->preparedByPosition}}</h5></h3>
                                </td>
                                <td colspan="25">
                                    <h3><h5>{{ $record->confirmedByPosition }}</h5></h3>
                                </td>
                                <td>
                                    <h3><h5>{{$record->approvedByPosition}}</h5></h3>
                                </td>

                            </tr>
                    
                        
                        @break
                    
                @endforeach
                </tfoot>
    
        </table>
    </tbody>
    
  
</table>