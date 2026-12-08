<!DOCTYPE html>
<html>
    <head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="icon" href="<?php echo base_url("/benfed.png"); ?>"> 
		<title>BENFED</title>
		<link href="<?php echo base_url("/assets/css/bootstrap.min.css");?>" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="<?php echo base_url("/assets/css/sb-admin.css");?>">
		<link rel="stylesheet" href="<?php echo base_url("/assets/css/select2.css");?>">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script type="text/javascript" src="<?php echo base_url("/assets/js/validation.js")?>"></script>
		<script type="text/javascript" src="<?php echo base_url("/assets/js/select2.js")?>"></script>
		<!-- <script type="text/javascript" src="<?php //echo base_url("/assets/js/select2.min.js")?>"></script> -->
		<link href="<?php echo base_url("/assets/css/bootstrap-toggle.css");?>" rel="stylesheet">
		<script type="text/javascript" src="<?php echo base_url("/assets/js/table2excel.js")?>"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url("/assets/js/bootstrap-toggle.js")?>" ></script> 
        

        <script type="text/javascript" src="<?php echo base_url("/assets/dist/jquery.validate.js")?>"></script>
        
    <style>
        .new-badge {
    background: #ff0000;
    color: #fff;
    font-size: 10px;
    padding: 2px 6px;
    margin-left: 6px;
    border-radius: 3px;
    font-weight: bold;
    animation: blink 1s infinite;
}

@keyframes blink {
    0% {opacity: 1;}
    50% {opacity: 0.4;}
    100% {opacity: 1;}
}
        .hr {
            display: block;
            margin-top: 0.5em;
            margin-bottom: 0.5em;
            margin-left: auto;
            margin-right: auto;
            border-style: inset;
            border-width: 1px;
        }
        .transparent_tag {

            background: transparent; 
            border: none;

        }
        .no-border {
            border: 0;
            box-shadow: none;
            width: 75px;
        }

        .tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;
  position: absolute;
  z-index: 1;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
}
.dropdown {
    padding: 0 18px;
}
.dropdown-content {
   
    min-width: 215px;
  
}
.sub-dropdown-content {
   
    min-width: 215px;
 
}


.badge-notify {
            background: red;
            position: relative;
            top: -6px;
            left: -10px;
        }
        #listmotification li{
            width: 100%;
        }
        .dropbtnt{
            padding: 0px !important;
            margin-right: 1em;
        }
    </style>

    
<style>
    .dropdown-left-manual {
  right: 0;
  left: auto;
  padding-left: 1px;
  padding-right: 1px;
}
</style>
  
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&display=swap" rel="stylesheet"> 
    <link href="<?php echo base_url("/assets/css/apps.css");?>" rel="stylesheet">
    <link href="<?php echo base_url("/assets/css/apps_newDashboard.css");?>" rel="stylesheet">
    <link href="<?php echo base_url("/assets/css/res.css");?>" rel="stylesheet">
    
    </head>  
    <body id="page-top" style="background-color: #eff3f6;">
    
    
        <header class="header_class">
<ul class="header_top">
    <li><strong>Branch Name: </strong><?php if(isset($this->session->userdata['loggedin']['branch_name'])){ echo $this->session->userdata['loggedin']['branch_name'];}?></li>
    <li><strong>Financial Year: </strong><?php if(isset($this->session->userdata['loggedin']['fin_yr'])){ echo $this->session->userdata['loggedin']['fin_yr'];}?></li>
    <li><strong>User: </strong><?php if(isset($this->session->userdata['loggedin']['user_name'])){ echo $this->session->userdata['loggedin']['user_name'];}?></li>
    <li><strong>Module:</strong> Fertilizer Management</li>
    <li class="date"><strong>Date: </strong> <?php echo date("d-m-Y");?>&nbsp;&nbsp;&nbsp;
    <?php if ($this->session->userdata['loggedin']['branch_id'] != "342") { ?>
        <a href="<?=base_url()?>index.php/fert/sppay/bpaymentlist"><i class="fa fa-bell" aria-hidden="true"></i><span style="color:#FF0000">(<?=pstot($this->session->userdata['loggedin']['branch_id'])?>)</span></a></li>
    <?php } ?>
    <li class="date">

    <!-- <?php if ($this->session->userdata['loggedin']['branch_id'] == "342") { ?>

<div class="dropdown">
    <div class="dropbtn dropbtnt">
        <a href="<?php echo site_url("notification"); ?>" style="color: white; text-decoration: none;"><i class="fa fa-bell" style="font-size: 0.73em;"></i> </a>
    </div>

</div>
<?php } else { ?>


<div class="dropdown">
    <div class="dropbtn dropbtnt">
        <a href="#" style="color: white; text-decoration: none;">
            <i class="fa fa-bell fa-fw" aria-hidden="true" style="font-size: 0.73em;"></i>
            <span class="badge progress-bar-danger badge-notify" id="notification"></span>
        </a>
    </div>
    <div class="dropdown-content dropdown-left-manual">
        <ul class="list-group" id="listmotification">

        </ul>
        <a href="<?= site_url('notification/my-notification');?>" style="text-align: center;">More Notification</a>
    </div>
</div>

<?php } ?> -->
</li>
</ul>
</header>
    
        <nav class="navbar navbar-inverse bg-primary">
                <div class="col-sm-2 logo_sec_main">
                    <div class="logo_sec">
                    <img src="<?php echo base_url("/benfed.png");?>" />
                    </div>
                </div>
         <div class="col-sm-10 navbarSectio">

                    <div class="dropdown">
                    <div class="dropbtn">
                    <a href="<?php echo site_url("Fertilizer_Login/main");?>" style="color: white; text-decoration: none;"><i class="fa fa-home"></i> Home</a>
                    </div> 
                    </div>
                    
                    <?php if($this->session->userdata['loggedin']['user_type']!="U" /*&& $this->session->userdata['loggedin']['ho_flag']=="Y"*/){?>
					<?php if($this->session->userdata['loggedin']['user_type']!="U" && $this->session->userdata['loggedin']['ho_flag']=="Y"){ ?>  
					<div class="dropdown">
						<div class="dropdown">
							<div class="dropbtn">
								<i class="fa fa-university" aria-hidden="true"></i>
									Upload
								<i class="fa fa-angle-down"></i>
							</div>
							<div class="dropdown-content">
								<div class="sub-dropdown">
                                <a class="sub-dropbtn">IFFCO <i class="fa fa-angle-right" style="float: right;"></i></a>
								<div class="sub-dropdown-content">
								<a href="<?php echo site_url("fertilizer/Upload_csv/index");?>">Excel/Bill Upload</a> 
								<a href="<?php echo site_url("fertilizer/Upload_csv/viewupload");?>">View Bill</a>            
								</div>
							   </div>
                               <div class="sub-dropdown">
								<a href="<?php echo site_url("fertilizer/Upload_csv/hdfcresponse");?>" class="sub-dropbtn">Settlement</a>
                               </div>
						  </div>
                          
					</div>
					</div>

                  <?php } ?>
                    <div class="dropdown">
                    
                        <div class="dropbtn">
                            <i class="fa fa-university" aria-hidden="true"></i>
                                Master
                            <i class="fa fa-angle-down"></i>
                        </div>
                        <div class="dropdown-content">
                          
                        <div class="sub-dropdown">
                             <?php if($this->session->userdata['loggedin']['user_type']!="U" && $this->session->userdata['loggedin']['ho_flag']=="Y"){?>
                            <a href="<?php echo site_url("source");?>">Company</a>
                            <a href="<?php echo site_url("measurement");?>">Unit</a>
                            <a href="<?php echo site_url("crCatg");?>">Credit Note Category</a>
                            <a href="<?php echo site_url("material");?>">Product</a>
                            <a href="<?php echo site_url("category");?>">Sale Rate Category</a>
                            <a href="<?php echo site_url("rateslab");?>">Sale Rate</a>
                            <a href="<?php echo site_url("BNK");?>">Bank Master</a>
                            <a href="<?php echo site_url("fomaster");?>">Fo Master</a> 
                            <!-- <a href="<?php //echo site_url("customer");?>">Society/Stock Point</a>	 -->
                            <?php 
                        // }elseif($this->session->userdata['loggedin']['user_type']!="U" && $this->session->userdata['loggedin']['ho_flag']!="Y" ){ 
                        }elseif($this->session->userdata['loggedin']['ho_flag']=="N"){
	                     ?>
						 <a href="<?php echo site_url("customer");?>">Society/Stock Point</a>
							<?php
                            if($this->session->userdata['loggedin']['ho_flag'] =='Y'){    ?>
                                <a href="<?php echo site_url("rateslab");?>">Sale Rate</a>
                           <?php      }
                         }elseif($this->session->userdata['loggedin']['user_id']=="sss1"){
                            ?>
                                <!-- <a href="<?php echo site_url("fomaster");?>">Fo Master</a>     -->
                            
                           <a href="<?php echo site_url("BNK");?>">Bank Master</a>
                            <!--<a href="<?php //echo site_url("finance/view_bank_master");?>">Bank</a>-->
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                  
                    <div class="dropdown">
                        <div class="dropbtn">
                            <i class="fa fa-university" aria-hidden="true"></i>
                                Transaction
                              
                            <i class="fa fa-angle-down"></i>
                        </div>
                        <?php if( $this->session->userdata['loggedin']['ho_flag']=="N"){?> 
                        <div class="dropdown-content">
                            <div class="sub-dropdown"> 
                            <!-- <a href="<?php echo site_url("stock/upload");?>">upload invoice</a>     -->
                              <a href="<?php echo site_url("adv/advancefilter");?>">Advance</a>
                              <a href="<?php echo site_url("fertilizer/advance/advtrans");?>">Advance Transfer</a>
                              <a href="<?php echo site_url("adv/advancefwd");?>">Advance Forward</a>
                              <a href="<?php echo site_url("adv/pending_amt_list");?>">Cumulative Advance Forward</a>
                              <a href="<?php echo site_url("stock/stock_entry");?>">Purchase</a>
                              <a href="<?php echo site_url("stock/shortage_entry");?>">Shortage Damage</a>
                              <a href="<?php echo site_url("stock/purackw");?>">Material acknowledge</a>
                              <a href="<?php echo site_url("trade/sale");?>">Sale</a>
                              <a href="<?php echo site_url("drcrnote/dr_note");?>">Credit Note </a>
                              <a href="<?php echo site_url("drcrnote/dr_note_tcs");?>">Debit Note TCS </a>
                              <a href="<?php echo site_url("drcrnote/dr_note_br");?>">Debit Note Br </a>
                              <a href="<?php echo site_url("drcrnote/dr_noteadj_br");?>">Debit Note Adjustment</a>
                              <a href="<?php echo site_url("drcrnote/yearlydr_note");?>">Yearly Credit Note </a>
                              <a href="<?php echo site_url("socpay/society_payment");?>">Receive Payment</a>
                              <?php 
$release_date = strtotime("2026-02-20");
$today = time();
$days = ($today - $release_date) / (60*60*24);
?>
                              <a href="<?php echo site_url("socpay/soc_payment_fwd");?>">Forward Payment
                              <?php if($days <= 20){ ?>
        <span class="new-badge">NEW</span>
    <?php } ?>
                            </a>
                              <!-- <a href="<?php echo site_url("virtualpnt/virtual_stk_point");?>">Secondary Stock Point</a> -->
                            </div>
                        </div>
                        <?php } ?>

                        <?php if( $this->session->userdata['loggedin']['ho_flag']=="Y"){?> 
                            <div class="dropdown-content">
                            <!-- <a href="<?php echo site_url("adv/company_advance");?>">Advance To Company</a>
                            <a href="<?php echo site_url("adv/company_advance_pending");?>">Pending Advance To Company</a> -->

                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">Advance To Company<i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                               <a href="<?php echo site_url("adv/company_advance");?>">Advance To Company</a>
                               <a href="<?php echo site_url("adv/company_advance_pending");?>">Pending Advance To Company</a>
                                </div>
                            </div>

                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">Credit Note <i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                               <a href="<?php echo site_url("drcrnote/cr_note");?>">Credit Note from Company </a>
                               <a href="<?php echo site_url("drcrnote/branch_crnote");?>">Branch Credit Note Realization</a>
                                </div>
                            </div>
                            <!-- <a href="<?php echo site_url("compay/company_payment");?>">Company Payment</a>
                            <a href="<?php echo site_url("compay/company_payment_pending");?>">Pending Company Payment</a> -->
                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">Company Payment<i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                               <a href="<?php echo site_url("compay/company_payment");?>">Company Payment</a>
                               <a href="<?php echo site_url("compay/company_payment_pending");?>">Pending Company Payment</a>
                            </div>
                            </div>
                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">IRN Cancel<i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                               <a href="<?php echo site_url("irncan");?>">Within 24 Hours </a>
                             <a href="<?php echo site_url("irncancr");?>"> After 24 Hours </a>
                             </div>
                            </div>
                            <a href="<?php echo site_url("b2ccel");?>"> B2C Cancel </a>
                            <a href="<?php echo site_url("fertilizer/Upload_csv/reconcile");?>"> Reconcile</a>
                            </div>
                    <?php } ?>
                    </div> 
                    
                    <div class="dropdown">
                        <div class="dropbtn">
                            <i class="fa fa-university" aria-hidden="true"></i>
                                Report
                            <i class="fa fa-angle-down"></i>
                        </div> 
                        <div class="dropdown-content">
						    <?php if( $this->session->userdata['loggedin']['ho_flag']!="Y"){?>
                            <div class="sub-dropdown">
                            <?php if($this->session->userdata['loggedin']) { ?>
                               <a href="<?php echo site_url("fert/rep/rateslab");?>">Sale Rate Slab</a>
                               <?php } ?>
                            </div>
                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">Stock <i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                                    <a href="<?php echo site_url("fert/rep/stkStmt");?>">Consolidated Stock</a>
                                    <a href="<?php echo site_url("fert/rep/stkScomp");?>">Companywise Stock</a>
                                    <a href="<?php echo site_url("fert/rep/stkstkpnt");?>">Stockpoint Wise Stock</a>
                                    <!-- <a href="<?php echo site_url("fert/rep/stkwsestprep");?>">Stock Point Wise Statement</a> -->
                                    <a href="<?php echo site_url("fert/rep/stkSprod");?>">Productwise Stock</a>
                                </div>
                            </div>
                            <div class="sub-dropdown">
                               <a class="sub-dropbtn">Register <i class="fa fa-angle-right" style="float: right;"></i></a> 
                               <div class="sub-dropdown-content">
                                    <a href="<?php echo site_url("fert/rep/saledelivery_reg");?>">Society Wise Delivery Register </a>
                                    <a href="<?php echo site_url("fert/rep/salecompdelivery_reg");?>">Company Wise Delivery Register </a>
                                </div>
                            </div>
							<?php } ?>
                            <div class="dropdown-content">
							   <?php if( $this->session->userdata['loggedin']['ho_flag']!="Y"){?>
                                 <div class="sub-dropdown">
								   <a class="sub-dropbtn">Purchase & Sale <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
                                   <?php 
$release_date = strtotime("2026-02-20");
$today = time();
$days = ($today - $release_date) / (60*60*24);
?>

                                   <a href="<?php echo site_url("fert/rep/choose_columns_br");?>">Dynamic Purchase sale report
                                   <?php if($days <= 20){ ?>
        <span class="new-badge">NEW</span>
    <?php } ?>
                                </a> 
									<a href="<?php echo site_url("fert/rep/stkSprodro");?>">RO Wise Purchase & Sale</a>
									<a href="<?php echo site_url("fert/rep/purrep");?>">Purchase Ledger</a>
									<a href="<?php echo site_url("fert/rep/salerep");?>">Sale Ledger</a>
									<a href="<?php echo site_url("fert/rep/salerepsoc");?>">Sale Ledger(Stock point Wise)</a>
									<a href="<?php echo site_url("fert/rep/ps_pl");?>">All Sale Purchase </a>
									<!-- <a href="<?php //echo site_url("fert/rep/salerep_psoc");?>">Society Wise Sale </a> -->
									</div>
                                 </div>
								<div class="sub-dropdown">
								 <a href="<?php echo site_url("fert/rep/cust_payblepaid");?>">Due Register</a> 
								 <a href="<?php echo site_url("fert/rep/soc_ledger");?>">Society Ledger</a>
                                 <a href="<?php echo site_url("fert/rep/overdue_list");?>">Overdue List</a>
                                 <a href="<?php echo site_url("fert/rep/outstanding_list_br");?>">Outstanding List</a>
                                 <a href="<?php echo site_url("fert/rep/tcs_payable");?>">TCS Payable</a>
                                 <a href="<?php echo site_url("fert/rep/dr_notebr");?>">Debit Note</a>
								</div>
                                <?php } ?>
                                
                                <?php if( $this->session->userdata['loggedin']['ho_flag']=="Y"){?>
                                <!--<div class="sub-dropdowncr"> -->
								<div class="sub-dropdown">
								<a class="sub-dropbtn">Credit Note Report <i class="fa fa-angle-right" style="float: right;"></i></a> 
									<div class="sub-dropdown-content">
									    <a href="<?php echo site_url("fert/rep/crnote_reliz_rep");?>"> Realization Report </a>
									    <a href="<?php echo site_url("fert/rep/crnoterep_ho");?>">Company Credit Note</a>
									    <a href="<?php echo site_url("fert/rep/crsummrep_ho");?>">District Wise Summary </a>
									</div>
                                </div>

                                <div class="sub-dropdown">
								<a class="sub-dropbtn">Monthly Report<i class="fa fa-angle-right" style="float: right;"></i></a> 
									<div class="sub-dropdown-content">
									    <a href="<?php echo site_url("fert/rep/stock_report");?>"> Stock </a>
									    <a href="<?php echo site_url("fert/rep/sale_report");?>"> Sale </a>
                                        <a href="<?php echo site_url("fert/rep/prod_type_sale_sumr");?>">Product Typewise Sale Summary</a>
									    <a href="<?php echo site_url("fert/rep/purchase_report");?>"> Purchase </a>
                                        <a href="<?php echo site_url("fert/rep/stkScomp_all");?>">Summary </a>
									    
									</div>
                                </div>
                                <a href="<?php echo site_url("fert/rep/soclst_ho");?>">Soceity List</a>
                                <a href="<?php echo site_url("fert/rep/soc_permnce_rep");?>">Soceity wise Performence</a>
                                <a href="<?php echo site_url("fert/rep/soc_permnce_qtyrep");?>">Soceity wise Performence(QTY)</a>
								<a href="<?php echo site_url("fert/rep/brwse_constk");?>">Consolidated Stock</a>
								<a href="<?php echo site_url("fert/rep/rateslabho");?>">Sale Rate Slab</a>
                                <a href="<?php echo site_url("fert/rep/tcs_report");?>">Tcs Report</a>
								<!--<div class="sub-dropdownbr"> -->
                                <div class="sub-dropdown">
                                   <a class="sub-dropbtn">Branchwise Report <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content"> 
                                   <?php 
$release_date = strtotime("2026-02-20");
$today = time();
$days = ($today - $release_date) / (60*60*24);
?> 
                                   <a href="<?php echo site_url("fert/rep/choose_columns");?>">Dynamic Purchase sale report
                                   <?php if($days <= 20){ ?>
        <span class="new-badge">NEW</span>
    <?php } ?>
</a>
                                </a>
                                   <!-- <a href="<?php echo site_url("fertilizer/chatbot/index");?>">chatbot(test)</a>   -->
										<a href="<?php echo site_url("fert/rep/stkStmt_ho");?>">Consolidated Stock</a>
                                        <a href="<?php echo site_url("fert/rep/stock_valuation");?>">Stock Valuation</a>
										<a href="<?php echo site_url("fert/rep/stkScomp_ho");?>">Companywise Stock</a>
										<?php 
$release_date = strtotime("2026-02-20");
$today = time();
$days = ($today - $release_date) / (60*60*24);
?>

                                        <a href="<?php echo site_url("fert/rep/purrepbr");?>">Purchase
                                        <?php if($days <= 20){ ?>
        <span class="new-badge">NEW</span>
    <?php } ?>
                                    </a>
										<a href="<?php echo site_url("fert/rep/salerepbr");?>">Sale</a>
										<a href="<?php echo site_url("fert/rep/active_society");?>">Active Society</a>
                                        <!-- <a href="<?php echo site_url("fert/rep/active_society");?>">Company Payment Forward Details</a> -->
                                        <a href="<?php echo site_url("fertilizer/report/company_fwd_detail");?>">Company Payment Forward Details</a>
									</div>
                                </div>
								<a href="<?php echo site_url("fert/rep/soc_wse_cr_dmd");?>"> Society wise Credit Note Demand.</a>
                                <?php if( $this->session->userdata['loggedin']['ho_flag']=="Y"){?> 
                                <div class="sub-dropdown">
                                   <a class="sub-dropbtn">Company <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
                                   <a href="<?php echo site_url("fert/rep/advance_report");?>"> Company Advance</a> 
                                   <a href="<?php echo site_url("fert/rep/advance_payment");?>">Company Payment</a>
                                   <a href="<?php echo site_url("fert/rep/company_payment");?>">Company Payment New</a>
                                   <a href="<?php echo site_url("fert/rep/company_advpayment");?>">Company Adv Payment New(Matix)</a>
                                 
                                   <a href="<?php echo site_url("fertilizer/report/advance_fwd_detail");?>">Advance Fwd Detail</a>
									</div>
                                </div>
                                <a href="<?php echo site_url("fert/rep/company_due");?>">Companywise districtwise due</a>
                                <a href="<?php echo site_url("fertilizer/report/cancel_invoice_list");?>">Invoice Cancel List</a>
                                <?php } ?>
								<a href="<?php echo site_url("fert/rep/soc_payblepaid");?>">Received From Society</a>

                                <!-- <div class="sub-dropdown">
                                   <a class="sub-dropbtn">Overdue List <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
                                    <a href="<?php echo site_url("fert/rep/overdue_list");?>">Overdue List</a>
                                    <a href="<?php echo site_url("fert/rep/overdue_list");?>">Overdue List</a>
									</div>
                                </div> -->

								<a href="<?php echo site_url("fert/rep/overdue_list");?>">Overdue List</a>
                                <?php 
$release_date = strtotime("2026-02-20");
$today = time();
$days = ($today - $release_date) / (60*60*24);
?>
                                <a href="<?php echo site_url("fert/rep/outstanding_list");?>">Outstanding Report
                                <?php if($days <= 7){ ?>
        <span class="new-badge">NEW</span>
    <?php } ?>
                            </a>

                                <?php if( $this->session->userdata['loggedin']['ho_flag']=="Y"){?> 
                                <div class="sub-dropdown">
                                   <a class="sub-dropbtn">Purchase & Sale Ledger <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
                                        <a href="<?php echo site_url("fert/rep/ps_pl_all_comp_dist");?>">Productwise & District</a>
                                        <a href="<?php echo site_url("fert/rep/ps_pl_all");?>">All Ledger</a>
									</div>
                                </div>
                                <?php } ?>

								<a href="<?php echo site_url("fert/rep/ps_soc");?>">District wise Distribution </a>
                                
								<!-- <a href="<?php echo site_url("fert/rep/yrwisesale");?>">Year Wise Sale</a> -->

                                <div class="sub-dropdown">
                                   <a class="sub-dropbtn">Year Wise Report <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
										


                                        <a href="<?php echo site_url("fert/rep/yrwssale");?>">Year Wise Sale</a>
								<!-- <a href="<?php echo site_url("fert/rep/yrcompwisesale");?>">Year Wise Company Wise Sale</a> -->
								<a href="<?php echo site_url("fert/rep/yrcompwssale");?>">Year Wise Company Wise Sale</a>
                                <a href="<?php echo site_url("fert/rep/prodcompwssale");?>">product & Company Wise Sale</a>
									</div>
                                </div>

								
                               <div class="sub-dropdown">
                                   <a class="sub-dropbtn">GST Report <i class="fa fa-angle-right" style="float: right;"></i></a> 
								   <div class="sub-dropdown-content">
										<a href="<?php echo site_url("fert/rep/gstrep");?>">GST INOUT Report B2B</a>
									   <a href="<?php echo site_url("fert/rep/gstrepb2c");?>">GST INOUT Report B2C</a>
										<a href="<?php echo site_url("fert/rep/hsnsumryrep");?>">B2B Sale GST HSN Summary</a>
                                        <a href="<?php echo site_url("fert/rep/hsnsumryrepb2c");?>">B2C Sale GST HSN Summary</a>
                                        <a href="<?php echo site_url("fert/rep/hsnsumrypurrep");?>">Purchase GST HSN Summary</a>
										<a href="<?php echo site_url("fert/rep/crngstreg");?>">GST CR Note Register</a>
										<a href="<?php echo site_url("fert/rep/crngstunreg");?>">GST CR Note UnRegister</a>
                                        <a href="<?php echo site_url("fert/rep/gstr1rep");?>">GSTR I</a>
                                        <a href="<?php echo site_url("fert/rep/gstr3brep");?>">GSTR 3B </a>
                                        <a href="<?php echo site_url("fert/rep/invoice_cnt");?>">Document Issue </a>
									</div>
                                </div>
								<?php } ?>
                            </div>
                        </div>
						
                    </div>

                    <div class="dropdown">
                        <div class="dropbtn">
                                <i class="fa fa-cog fa-spin fa-fw" aria-hidden="true"></i>
                                Setting
                                <i class="fa fa-angle-down"></i>
                            </div>
                            <div class="dropdown-content">
                           
                            
                           
                            <a href="<?php echo site_url('/user_add'); ?>">Create User</a>
                            <?php 
                             if($this->session->userdata['loggedin']['user_type']=="A"){ ?>
                                <a href="<?php echo site_url('/userlist_admin'); ?>">User List </a>
                            <?php } 
                             if($this->session->userdata['loggedin']['user_type']!="U" && $this->session->userdata['loggedin']['user_type']!="A"){ ?>
                            <!-- <a href="<?php echo site_url('/user'); ?>">User List</a> -->
                            <?php }?>
                            <a href="<?php echo site_url("/admins/edite_userProfile"); ?>">Edit Profile</a>
                            <a href="<?php echo site_url("/admins/change_passwoerd"); ?>">Change Password</a>
                            </div>
                    </div>
                    <div class="dropdown">
                    <div class="dropdown">
                        <div class="dropbtn">
                            <a href="<?php echo site_url("Fertilizer_Login/logout") ?>" style="color: white; text-decoration: none;"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
                        </div>    
                    </div>    
                   </div>
            </div>
        </nav>
    <section>