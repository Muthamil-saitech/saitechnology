<?php include('mail_header.php'); ?>
<table cellpadding="0" cellspacing="0" width="100%" style="margin:0 auto; padding:10px;" bgcolor="#fff">
	<tr><td style="text-align:center;"><p style="font-size:25px; font-weight:bold; margin-bottom:0px;margin-top:20px;">Donation Receipt</p></td></tr>
	<tr><td style="text-align:right;"><p style="font-size:16px; font-weight:bold; margin-bottom:0px;margin-top:20px;margin-right:20px;">Date : <span style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php echo date('d-m-Y'); ?></span></p></td></tr>	
</table>
<table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;width: 100%;margin-top:30px;padding-left:20px;padding-right:20px;">
	<tr>
		<td style="width:20%;text-align:left;"><b>Contributor Name</b></td>
		<td style="width:2%"></td>
		<td style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php echo @$name_title.'. '.@$full_name; ?></td>
	</tr>
</table>
<table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;width: 100%;margin-top:30px;padding-left:20px;padding-right:20px;">
	<tr>
		<td style="width:20%;text-align:left;"><b>Contributed Cost</b></td>
		<td style="width:2%"></td>
		<td style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php echo @amount($amount); ?></td>
	</tr>
</table>
<table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;width: 100%;margin-top:30px;padding-left:20px;padding-right:20px;">
	<tr>
		<td style="width:20%;text-align:left;"><b>City</b></td>
		<td style="width:2%"></td>
		<td style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php if(isset($city) && $city != '') { echo @$city; } else { echo '-'; }?></td>
	</tr>
</table>
<table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;width: 100%;margin-top:30px;padding-left:20px;padding-right:20px;">
	<tr>
		<td style="width:20%;text-align:left;"><b>State</b></td>
		<td style="width:2%"></td>
		<td style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php echo @$state_title; ?></td>
	</tr>
</table>
<table align="center" cellpadding="0" cellspacing="0" style="margin:0 auto;width: 100%;margin-top:30px;padding-left:20px;padding-right:20px;">
	<tr>
		<td style="width:20%;text-align:left;"><b>Country</b></td>
		<td style="width:2%"></td>
		<td style="width:75%;border-bottom: 1px solid #808080;text-align:center;"><?php echo @$country_name; ?></td>
	</tr>
</table>

<?php include('mail_footer.php'); ?>