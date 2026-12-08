<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ReportModel extends CI_Model
{

    
    public function f_select($table, $select = NULL, $where = NULL, $type=NULL)
    {
        if (isset($select)) {
            $this->db->select($select);
        }

        if (isset($where)) {
            $this->db->where($where);
        }

        $value = $this->db->get($table);

        if ($type == 1) {
            return $value->row();
        } else {
            return $value->result();
        }
    }

    /**********Procedure for Consolidated Stock at branch*******************/

     public function p_consolidated_stock($all_data)
     {
 
         try {
             $this->db->reconnect();
 
             $sql = "CALL `p_consolidated_stock`(?,?,?)";
 
             $data_w = $this->db->query($sql, $all_data);
              
             $this->db->close();
         } catch (Exception $e) {
             echo $e->getMessage();
         }
 
         return $data_w->result();

     }

      /**********Procedure for Consolidated Stock at head office*******************/

      public function p_consolidated_stock_all($all_data)
      {
  
          try {
              $this->db->reconnect();
  
              $sql = "CALL `p_consolidated_stock_all`(?,?)";
  
              $data_w = $this->db->query($sql, $all_data);
               
              $this->db->close();
          } catch (Exception $e) {
              echo $e->getMessage();
          }
  
          return $data_w->result();
 
      }

  /************Procedure for Companywise Consolidated Stock at branch*************/  
   public function p_companywise_stock($all_data)
   {
            $fr_dt = $all_data[0];
            $to_dt = $all_data[1];
       try {
           $this->db->reconnect();

           $sql = "CALL `p_companywise_stock`(?,?,?,?)";

           $data_w = $this->db->query($sql, $all_data);
            
           $this->db->close();
       } catch (Exception $e) {
           echo $e->getMessage();
       }

       //return $data_w->result();

       $sql = $this->db->query("select a.comp_name,a.prod_desc,a.unit,a.opening,a.purchase,a.sale,a.closing,a.container,a.unit_id,a.hsn_code,
       (select round(sum(b.rate)/count(b.rate),3)   from td_purchase b  where a.prod_id=b.prod_id )as avg_rate
             from   tt_consolidated_stock a");
       return $data = $sql->result();

   }

   /************Procedure for Companywise Consolidated Stock at Head Office*************/  
   public function p_companywise_stock_all($all_data)
   {
   
            $fr_dt = $all_data[0];
            $to_dt = $all_data[1];

       try {
           $this->db->reconnect();

           $sql = "CALL `p_companywise_stock_all`(?,?,?)";

           $data_w = $this->db->query($sql, $all_data);
           
           $this->db->close();
       } catch (Exception $e) {
           echo $e->getMessage();
       }

      // return $data_w->result();
      $sql = $this->db->query("select a.comp_name,a.prod_desc,a.unit,a.opening,a.purchase,a.sale,a.closing,a.container,a.unit_id,a.hsn_code,
      (select round(sum(b.rate)/count(b.rate),3)   from td_purchase b  where a.prod_id=b.prod_id )as avg_rate
            from   tt_consolidated_stock a");
      return $data = $sql->result();

   }

/******************Procedure for Productwise stock at Branch******************************** */  
public function f_get_purchase_Productwise($frmDt, $toDt, $branch,$prod_id)
{
    $date=array($frmDt,$toDt,$branch,$prod_id);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_productwise_stock`(?,?,?,?)";

        $data_w = $this->db->query($sql, $date);
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    return $data_w->result();

}

/******************Procedure for Due Register at Branch******************************** */  
public function f_get_soc_pay($frmDt, $toDt, $branch)
{
    $date=array($frmDt,$toDt,$branch);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_due_register`(?,?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    return $data_w->result();

}


/******************Monthly stock report at HO******************************** */  
public function stock_report_Popu_pro($frmDt, $toDt)
{
    $date=array($frmDt,$toDt);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_populate_product`(?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/stock_report/table.php',$dataarray);

}
public function papulate_blance($frmDt, $toDt,$dist)
{
    $date=array($frmDt,$toDt,$dist);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_monthly_stock`(?,?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/stock_report/table.php',$dataarray);

}

// ================================ end stock report =======================================

// ================================ Monthly sale stock report at HO =======================================
public function stock_report_Popu_sale($frmDt, $toDt)
{
    $date=array($frmDt,$toDt);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_populate_product`(?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/sale/table.php',$dataarray);

}
function papulate_blance_sale($fDate, $tDate,$dist){
    $date=array($fDate,$tDate,$dist);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_monthly_sale`(?,?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }
    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/sale/table.php',$dataarray);
}
// ================================ End sale stock report =======================================

// ================================ Monthly Purchase stock report at HO =======================================
public function stock_report_Popu_purchase($frmDt, $toDt)
{
    $date=array($frmDt,$toDt);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_populate_product`(?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }


    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/purchase/table.php',$dataarray);

}
function papulate_blance_purchase($fDate, $tDate,$dist){
    $date=array($fDate,$tDate,$dist);
    try {
        $this->db->reconnect();

        $sql = "CALL `p_monthly_purchase`(?,?,?)";

        $data_w = $this->db->query($sql, $date);
        
        $this->db->close();
    } catch (Exception $e) {
        echo $e->getMessage();
    }
    $dataarray['data']= $data_w->result();
    return $this->load->view('report/monthlyReport/purchase/table.php',$dataarray);
}
// ================================ End purchase stock report =======================================

    // git add check  add some

    public function f_get_product_list($branch, $frmDt)
    {
        /*$query  = $this->db->query("select a.PROD_ID,a.PROD_DESC,a.COMPANY,a.unit,b.COMP_ID,
                                     b.COMP_NAME,b.short_name
                              from   mm_product a,mm_company_dtls b
                              where  a.COMPANY = b.COMP_ID
                              order by a.COMPANY,a.PROD_ID");*/

        $query  = $this->db->query("select Distinct a.prod_id,b.PROD_DESC,a.comp_id,b.unit,
                                        c.COMP_NAME,c.short_name,b.qty_per_bag
                                from   td_purchase a,mm_product b,mm_company_dtls c
                                where  a.prod_id = b.PROD_ID
                                and    a.comp_id = c.COMP_ID
                                and     a.br       = $branch
                                order by a.comp_id,a.prod_id");

        return $query->result();
    }

    public function f_get_product_list_nw($frmDt)
    {
        /*$query  = $this->db->query("select a.PROD_ID,a.PROD_DESC,a.COMPANY,a.unit,b.COMP_ID,
                                     b.COMP_NAME,b.short_name
                              from   mm_product a,mm_company_dtls b
                              where  a.COMPANY = b.COMP_ID
                              order by a.COMPANY,a.PROD_ID");*/

        $query  = $this->db->query("select Distinct a.prod_id,b.PROD_DESC,a.comp_id,b.unit,
                                        c.COMP_NAME,c.short_name,b.qty_per_bag
                                from   td_purchase a,mm_product b,mm_company_dtls c
                                where  a.prod_id = b.PROD_ID
                                and    a.comp_id = c.COMP_ID
                               
                              
                                order by a.comp_id,a.prod_id");

        return $query->result();
    }

    public function f_get_product_list_rep($branch, $prod_id)
    {


        $query  = $this->db->query("select Distinct a.prod_id,a.ro_no,b.PROD_DESC,a.comp_id,b.unit,b.prod_desc,d.unit_name,
                                        c.COMP_NAME,c.short_name,b.qty_per_bag
                                from   td_purchase a,mm_product b,mm_company_dtls c,mm_unit d
                                where  a.prod_id = b.PROD_ID
                                and    a.comp_id = c.COMP_ID
                                and    b.unit=d.id
                                and    a.prod_id = '$prod_id'
                                and     a.br       = $branch
                                order by a.comp_id,a.prod_id");

        return $query->result();
    }
    public function f_get_product_list_companywise($branch, $frmDt, $comp_id)
    {

        $query  = $this->db->query("select Distinct a.prod_id,b.PROD_DESC,a.comp_id,b.unit,
                                        c.COMP_NAME,c.short_name,b.qty_per_bag
                                    from   td_purchase a,mm_product b,mm_company_dtls c
                                    where  a.prod_id = b.PROD_ID
                                    and    a.comp_id = c.COMP_ID
                                 
                                    and     a.br       = $branch
                                    and a.comp_id=$comp_id
                                    order by a.comp_id,a.prod_id");

        return $query->result();
    }


    public function f_get_allproduct_companywise($branch, $frmDt, $comp_id)
    {


        $query  = $this->db->query("select Distinct b.prod_id,b.PROD_DESC,c.comp_id,b.unit,b.qty_per_bag,
                                        c.COMP_NAME,c.short_name
                                from   mm_product b,mm_company_dtls c
                                where  b.company=c.comp_id
                                and    c.comp_id = '$comp_id'
                             
                                order by c.comp_id,b.prod_id");

        return $query->result();
    }


    public function f_get_district_asc()
    {

        $query  = $this->db->query("SELECT * FROM `md_branch` order by branch_name asc");

        return $query->result();
    }
// =================================End Sale Rate Slab at HO=========================
    public function f_get_salerateho($comp_id, $district, $frm_date, $to_date, $fin_id)
    {

        $sql = "SELECT a.sale_rtgst,`a`.`frm_dt`, `a`.`to_dt`, `a`.`catg_id`, `a`.`sp_mt`, `a`.`sp_bag`, `a`.`sp_govt`,`a`.`pur_rate`, `b`.`cate_desc`, `c`.`PROD_DESC` 
            FROM `mm_sale_rate` `a`, `mm_category` `b`, `mm_product` `c` 
            WHERE `a`.`catg_id` = `b`.`sl_no` 
            AND `a`.`prod_id` = `c`.`PROD_ID` 
            AND `a`.`comp_id` = '$comp_id' 
            AND `a`.`district` = '$district' 
            AND `a`.`frm_dt` >= '$frm_date' 
            AND `a`.`frm_dt` <= '$to_date' 
            AND `a`.`fin_id` = '$fin_id' 
            order by c.PROD_DESC,b.cate_desc,a.frm_dt";

        $query  = $this->db->query($sql);

        return $query->result();
    }
// =================================End Sale Rate Slab at HO=========================
    public function  f_get_scendry_stk_point($branch)
    {
        $query = $this->db->query("select  distinct a.stock_point as soc_id,b.soc_name as soc_name
                                        from td_purchase a,mm_ferti_soc b
                                        where a.stock_point=b.soc_id
                                        and  a.br=$branch");
        // echo $this->db->last_query();
        // die();
        return $query->result();
    }



    public function f_get_product_dtls_stkp_wse($branch, $frmDt, $to_dt, $comp_id, $prod_id, $soc_id)
    {

        $query = $this->db->query("select b.PROD_DESC,c.COMP_NAME,d.soc_name,b.unit,b.qty_per_bag
            from td_sale a ,mm_product b ,mm_company_dtls c,mm_ferti_soc d
            where a.prod_id=b.prod_id
            and a.comp_id=c.comp_id
            and a.soc_id=d.soc_id
            and a.prod_id=$prod_id
            and a.br_cd=$branch
            and d.soc_id=$soc_id 
            and do_dt between '$frmDt' and   '$to_dt' ");
        return $query->result();
    }
    public function f_get_product_comp_prod_ro($branch, $frmDt, $to_dt, $comp_id, $prod_id, $ro)
    {

        $query = $this->db->query("select a.prod_id,a.ro_no, (select GROUP_CONCAT(trans_do) 
                                                                from td_sale a,mm_company_dtls b,mm_product c
                                                                where a.comp_id =b.comp_id
                                                                and   a.prod_id = c.prod_id
                                                                and a.br_cd     = $branch
                                                                and   a.do_dt between '$frmDt' and '$to_dt'
                                                                and   a.sale_ro    ='$ro')sale_trans_ro,
                                        a.comp_id,a.unit,b.COMP_NAME,c.PROD_DESC,b.short_name,c.qty_per_bag
                                                                        from td_purchase a,mm_company_dtls b,mm_product c
                                                                        where a.comp_id =b.comp_id
                                                                        and   a.prod_id = c.prod_id
                                                                        and a.br  = $branch
                                                                        and   a.trans_dt between '$frmDt' and '$to_dt'
                                                                        and   a.trans_flag = 1
                                                                        and   a.ro_no      = '$ro'
                                            UNION
                                            select a.prod_id,a.sale_ro,GROUP_CONCAT(trans_do) sale_trans_ro,a.comp_id,a.unit,b.COMP_NAME,c.PROD_DESC,b.short_name,c.qty_per_bag
                                            from td_sale a,mm_company_dtls b,mm_product c
                                            where a.comp_id =b.comp_id
                                            and   a.prod_id = c.prod_id
                                            and a.br_cd     = $branch
                                            and   a.do_dt between '$frmDt' and '$to_dt'
                                            and   a.sale_ro    ='$ro'");

        return $query->result();
    }

    /******************************************************************* */

    public function f_get_balance_all($frmDt, $toDt)
    {
        if ($frmDt >= '2021-04-01') {

            $data = $this->db->query("Select district_name,tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as opn_qty, 
                ifnull(Sum(lqd_qty ),0) + ifnull(sum(lqd_tot_pur),0)  - ifnull(sum(lqd_tot_sale),0) as lqd_opn_qty,tot_pur, lqd_tot_pur,tot_sale,sum(tot_sale)tot_sale,lqd_tot_sale,0 cls_qty
            from (
                select  district_name,sum(qty)+sum(tot_pur)-sum(tot_sale) qty,sum(lqd_qty)+sum(lqd_tot_pur)-sum(lqd_tot_sale)lqd_qty ,0 tot_pur,0 lqd_tot_pur,0 tot_sale,0 lqd_tot_sale
                from(
                select b.district_name as district_name,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
                if(c.unit=6,a.qty/10000, 0))))),3)qty,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_qty,0 tot_pur,0 lqd_tot_pur,0 tot_sale, 0 lqd_tot_sale
                                from tdf_opening_stock a,md_district b,mm_product c
                                where    balance_dt ='2020-04-01'
                                and a.branch_id=b.district_code 
                                and  a.prod_id=c.prod_id
                                group by b.district_name
                                union
                select b.district_name ,0 qty,0 ldq_qty,0 tot_pur,0 lqd_tot_pur,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
                if(c.unit=6,a.qty/10000, 0))))),3) tot_sale,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_sale
                                  from td_sale a,md_district b,mm_product c
                                  where   do_dt <'$frmDt'
                                  and a.br_cd=b.district_code 
                                  and a.prod_id=c.prod_id
                                  group by   b.district_name
                UNION
                select b.district_name ,0 qty,0 lqd_qty,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
                if(c.unit=6,a.qty/10000, 0))))),3) tot_pur, round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_pur,
                0 tot_sale,0 lqd_tot_sale
                                  from td_purchase a ,md_district b,mm_product c
                                  where  trans_dt <'$frmDt'
                                  and   trans_flag = 1
                                  and a.prod_id=c.prod_id
                                  and a.br=b.district_code 
                                  group by b.district_name)a
                                  group by district_name
                  UNION
                  select b.district_name as district_name, 0 qty,0 lqd_qty,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
                  if(c.unit=6,a.qty/10000, 0))))),3), round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_pur,0 tot_sale, 0 lqd_tot_sale
                  from td_purchase a,md_district b,mm_product c
                  where   trans_dt between '$frmDt' and  '$toDt'
                  and a.br=b.district_code 
                  and   trans_flag = 1
                  and a.prod_id=c.prod_id
                  group by b.district_name
                  UNION
                  select  b.district_name ,0 qty,0 lqd_qty,0 tot_pur,0 lqd_tot_pur,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
                  if(c.unit=6,a.qty/10000, 0))))),3) tot_sale,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_sale
                  from td_sale a,md_district b,mm_product c
                  where    do_dt between '$frmDt' and '$toDt'
                  and a.br_cd=b.district_code 
                  and a.prod_id=c.prod_id
                  group by  b.district_name)a
              group by district_name
              order by district_name");
            //   echo $this->db->last_query();
            //   exit;
        } else {

            $data = $this->db->query("Select prod_id,tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as cls_qty
            from (
                select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale
                from(
                select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale
                                from tdf_opening_stock
                                where    balance_dt ='2020-04-01'
                                group by prod_id
                                union
                select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                                  from td_sale
                                  where  do_dt <'$frmDt'
                                  group by prod_id
                UNION
                select prod_id,ifnull(sum(qty),0) tot_pur,0 qty,0 tot_sale
                                  from td_purchase
                                  where trans_dt <'$frmDt'
                                  and   trans_flag = 1
                                  group by prod_id)a
                                  group by prod_id
                  UNION
                  select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale
                  from td_purchase
                  where trans_dt between '$frmDt' and  '$toDt'
                  and   trans_flag = 1
                  group by prod_id
                  UNION
                  select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                  from td_sale
                  where  do_dt between '$frmDt' and '$toDt'
                  group by prod_id)a
              group by prod_id
              order by prod_id");
        }

        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }

    /******************************************************************** */

    public function f_get_balance($branch, $frmDt, $toDt)
    {
        /*if ($frmDt>='2021-04-01') {

                $data = $this->db->query("Select prod_id,tot_sale,ifnull(sum(tot_sale),0)tot_sale,ifnull(Sum(qty ),0) + ifnull(sum(tot_pur),0) - ifnull(sum(tot_sale),0) as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,0 cls_qty
            from (
                select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale
                from(
                select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale
                                from tdf_opening_stock
                                where branch_id	    = $branch
                                and   balance_dt ='2020-04-01'
                                group by prod_id
                                union
                select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                                  from td_sale
                                  where br_cd	    = $branch
                                  and   do_dt <'$frmDt'
                                  group by prod_id
                UNION
                select prod_id,ifnull(sum(qty),0) tot_pur,0 qty,0 tot_sale
                                  from td_purchase
                                  where br	    =$branch
                                  and   trans_dt <'$frmDt'
                                  and   trans_flag = 1
                                  group by prod_id)a
                                  group by prod_id
                  UNION
                  select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale
                  from td_purchase
                  where br	    = $branch
                  and   trans_dt between '$frmDt' and  '$toDt'
                  and   trans_flag = 1
                  group by prod_id
                  UNION
                  select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                  from td_sale
                  where br_cd	    = $branch
                  and   do_dt between '$frmDt' and '$toDt'
                  group by prod_id)a
              group by prod_id
              order by prod_id");*/
        if ($frmDt >= '2022-04-01') {
            $data = $this->db->query("Select prod_id,tot_sale,ifnull(sum(tot_sale),0)tot_sale,ifnull(Sum(qty ),0) + ifnull(sum(tot_pur),0) - ifnull(sum(tot_sale),0) as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,0 cls_qty
            from (
                select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale
                from(
                select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale
                                from tdf_opening_stock
                                where branch_id	    = $branch
                                and   balance_dt ='2020-04-01'
                                group by prod_id)a
                                  group by prod_id
                  UNION
                  select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale
                  from td_purchase
                  where br	    = $branch
                  and   trans_dt between '$frmDt' and  '$toDt'
                  and   trans_flag = 1
                  group by prod_id
                  UNION
                  select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                  from td_sale
                  where br_cd	    = $branch
                  and   do_dt between '$frmDt' and '$toDt'
                  group by prod_id)a
              group by prod_id
              order by prod_id");
        } else {

            $data = $this->db->query("Select prod_id,tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as cls_qty
            from (
                select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale
                from(
                select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale
                                from tdf_opening_stock
                                where branch_id	    = $branch
                                and   balance_dt ='2020-04-01'
                                group by prod_id
                                union
                select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                                  from td_sale
                                  where br_cd	    = $branch
                                  and   do_dt <'$frmDt'
                                  group by prod_id
                UNION
                select prod_id,ifnull(sum(qty),0) tot_pur,0 qty,0 tot_sale
                                  from td_purchase
                                  where br	    =$branch
                                  and   trans_dt <'$frmDt'
                                  and   trans_flag = 1
                                  group by prod_id)a
                                  group by prod_id
                  UNION
                  select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale
                  from td_purchase
                  where br	    = $branch
                  and   trans_dt between '$frmDt' and  '$toDt'
                  and   trans_flag = 1
                  group by prod_id
                  UNION
                  select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale
                  from td_sale
                  where br_cd	    = $branch
                  and   do_dt between '$frmDt' and '$toDt'
                  group by prod_id)a
              group by prod_id
              order by prod_id");
        }

        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }
    ////////////////////////////////////////
    public function f_get_crdemand($branch, $frmDt, $toDt)
    {

        $data = $this->db->query("select  sum(dep_amt)dep_amt,sum(adj_amt)adj_amt,sum(dep_amt)- sum(adj_amt)demand,soc_name
                         from(
                        select  0 dep_amt,ifnull(sum(a.paid_amt),0)adj_amt ,a.soc_id,b.soc_name
                                FROM tdf_payment_recv a,mm_ferti_soc b
                                WHERE a.branch_id=b.district
                                and   a.branch_id='$branch'
                                and a.pay_type='6'
								and a.soc_id=b.soc_id
                                and   a.paid_dt between '$frmDt' and '$toDt'
                        group by a.soc_id ,b.soc_name
                        
                        union
                        
                        select  ifnull(sum(a.tot_amt),0),0,a.soc_id,b.soc_name  from  tdf_dr_cr_note a,mm_ferti_soc b
                        where a.trans_flag='R'
                        and a.note_type='D'
                        and a.branch_id='$branch'
                        and a.branch_id=b.district
						and a.soc_id=b.soc_id
                        group by a.soc_id,b.soc_name )a
                        group by  soc_name");

        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }
    /********************************************************* */
    public function f_get_balance_rowiseall($branch, $from_dt, $to_dt, $opndt)
    {

        $data = $this->db->query("Select prod_id,tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as opn_qty, 
    ifnull(Sum(lqd_qty ),0) + ifnull(sum(lqd_tot_pur),0)  - ifnull(sum(lqd_tot_sale),0) as lqd_opn_qty,tot_pur, lqd_tot_pur,tot_sale,sum(tot_sale)tot_sale,lqd_tot_sale,0 cls_qty
from (
    select  a.prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,sum(lqd_qty)+sum(lqd_tot_pur)-sum(lqd_tot_sale)lqd_qty ,0 tot_pur,0 lqd_tot_pur,0 tot_sale,0 lqd_tot_sale
    from(
    select a.prod_id,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
    if(c.unit=6,a.qty/10000, 0))))),3)qty,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_qty,0 tot_pur,0 lqd_tot_pur,0 tot_sale, 0 lqd_tot_sale
                    from tdf_opening_stock a,md_district b,mm_product c
                    where a.balance_dt ='2020-04-01'
                    and   a.branch_id	  = $branch
                    and a.prod_id=c.prod_id
                    and   a.branch_id=b.district_code 
                    group by a.prod_id
                    union
    select a.prod_id ,0 qty,0 lqd_qty,0 tot_pur,0 lqd_tot_pur,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
    if(c.unit=6,a.qty/10000, 0))))),3) tot_sale,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_sale
                      from td_sale a,md_district b,mm_product c
                      where  a.do_dt <'$from_dt'
                      and  a.br_cd	= $branch
                      and a.prod_id=c.prod_id
                      and a.br_cd=b.district_code 
                      group by   a.prod_id
    UNION
    select a.prod_id ,0 qty,0 lqd_qty,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
    if(c.unit=6,a.qty/10000, 0))))),3) tot_pur, round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_pur,
    0 tot_sale,0 lqd_tot_sale
                      from td_purchase a ,md_district b,mm_product c
                      where  trans_dt <'$from_dt'
                      and  a.br	    = $branch
                      and   trans_flag = 1
                      and a.prod_id=c.prod_id
                      and a.br=b.district_code 
                      group by a.prod_id)a
                      group by prod_id
      UNION
      select a.prod_id, 0 qty,0 lqd_qty,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
      if(c.unit=6,a.qty/10000, 0))))),3), round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_pur,0 tot_sale, 0 lqd_tot_sale
      from td_purchase a,md_district b,mm_product c
      where   trans_dt between '$from_dt' and  '$to_dt'
      and  a.br	    = $branch
      and a.br=b.district_code 
      and a.prod_id=c.prod_id
      and   trans_flag = 1
      group by a.prod_id
      UNION
      select  a.prod_id ,0 qty,0 lqd_qty,0 tot_pur,0 lqd_tot_pur,round(sum(if(c.unit=2,a.qty/1000,if(c.unit=1,a.qty,if(c.unit=4,a.qty/10,
      if(c.unit=6,a.qty/10000, 0))))),3) tot_sale,round(sum(if(c.unit=5,a.qty/1000,if(c.unit=3,a.qty,0))),3)lqd_tot_sale
      from td_sale a,md_district b,mm_product c
      where    do_dt between '$from_dt' and '$to_dt'
      and br_cd	    = $branch
      and a.prod_id=c.prod_id
      and a.br_cd=b.district_code 
      group by  a.prod_id)a
  group by prod_id
  order by prod_id");

        //     $data = $this->db->query("Select prod_id,ifnull(Sum(qty ),0)  as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as cls_qty,ro_no
        //     from (
        //     select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale,ro_no
        //     from(
        //     select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale,ro_no
        //                     from tdf_opening_stock
        //                     where branch_id	    = $branch
        //                     and   balance_dt ='2020-04-01'
        //                     group by prod_id,ro_no
        //                     union
        //     select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale,sale_ro
        //                       from td_sale
        //                       where br_cd	    = $branch
        //                       and   do_dt <'$from_dt'
        //                       group by prod_id,sale_ro
        //     UNION
        //     select prod_id,ifnull(sum(qty),0) qty,0 tot_pur,0 tot_sale,ro_no
        //                       from td_purchase
        //                       where br	    =$branch
        //                       and   trans_dt < '$from_dt' 
        //                       and   trans_flag = 1
        //                       group by prod_id,ro_no)a
        //                       group by prod_id,ro_no
        //       UNION
        //       select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale,ro_no
        //       from td_purchase
        //       where br	    = $branch
        //       and   trans_dt between '$from_dt' and  '$to_dt'
        //       and   trans_flag = 1
        //       group by prod_id,ro_no
        //       UNION
        //       select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale,sale_ro
        //       from td_sale
        //       where br_cd	    = $branch
        //       and   do_dt between '$from_dt' and '$to_dt'
        //       group by prod_id,sale_ro)a
        //   group by prod_id,ro_no
        //   order by prod_id");


        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }

    ////////////////////////////////////////////////
    public function f_get_balance_rowise($branch, $from_dt, $to_dt, $opndt)
    {



        $data = $this->db->query("Select prod_id,ifnull(Sum(qty ),0)  as opn_qty, tot_pur, tot_sale,sum(tot_sale)tot_sale,ifnull(Sum(qty ),0) + sum(tot_pur)  - sum(tot_sale) as cls_qty,ro_no
            from (
                select prod_id,sum(qty)+sum(tot_pur)-sum(tot_sale)qty,0 tot_pur,0 tot_sale,ro_no
                from(
                select prod_id,sum(ifnull(qty,0))qty,0 tot_pur,0 tot_sale,ro_no
                                from tdf_opening_stock
                                where branch_id	    = $branch
                                and   balance_dt ='2020-04-01'
                                group by prod_id,ro_no
                                union
                select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale,sale_ro
                                  from td_sale
                                  where br_cd	    = $branch
                                  and   do_dt <'$from_dt'
                                  group by prod_id,sale_ro
                UNION
                select prod_id,ifnull(sum(qty),0) qty,0 tot_pur,0 tot_sale,ro_no
                                  from td_purchase
                                  where br	    =$branch
                                  and   trans_dt < '$from_dt' 
                                  and   trans_flag = 1
                                  group by prod_id,ro_no)a
                                  group by prod_id,ro_no
                  UNION
                  select prod_id, 0 qty,ifnull(sum(qty),0)tot_pur,0 tot_sale,ro_no
                  from td_purchase
                  where br	    = $branch
                  and   trans_dt between '$from_dt' and  '$to_dt'
                  and   trans_flag = 1
                  group by prod_id,ro_no
                  UNION
                  select prod_id,0 qty,0 tot_pur,ifnull(sum(qty),0) tot_sale,sale_ro
                  from td_sale
                  where br_cd	    = $branch
                  and   do_dt between '$from_dt' and '$to_dt'
                  group by prod_id,sale_ro)a
              group by prod_id,ro_no
              order by prod_id");


        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }

    public function f_get_purchase($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select b.prod_id, ifnull(sum(a.qty),0)tot_pur
                                        from td_purchase a,mm_product b
                                        where a.br	    = $branch
                                        and a.prod_id=b.prod_id
                                        and   a.trans_dt between '$frmDt' and '$toDt'
                                        and   a.trans_flag = 1
                                        group by b.prod_id");

        return $query->result();
    }




    public function f_get_purchase_all($frmDt, $toDt)
    {
       
        $query  = $this->db->query(" select c.district_name, sum(qty)purqty,round(sum(if(b.unit=2,a.qty/1000,if(b.unit=1,a.qty,if(b.unit=4,a.qty/10,
                                        if(b.unit=6,a.qty/10000, 0))))),3)sld_tot_pur,
                                        round(sum(if(b.unit=5,a.qty/1000,if(b.unit=3,a.qty,0))),3)lqd_tot_pur
                                        from td_purchase a,mm_product b,md_district c
                                        where a.prod_id=b.prod_id
                                        and  a.trans_dt between '$frmDt' and '$toDt'
                                        and a.br=c.district_code
                                        and a.unit=b.unit
                                        group by c.district_name");

        return $query->result();
    }

    // public function f_get_purchase_rowise($branch, $frmDt, $toDt)
    // {
    //     $query  = $this->db->query("select b.prod_id, ifnull(sum(a.qty),0)tot_pur,a.ro_no,b.unit
    //                                     from td_purchase a,mm_product b
    //                                     where a.br        = $branch
    //                                     and a.prod_id=b.prod_id
                                        
    //                                     and   a.trans_dt between '$frmDt' and '$toDt'
    //                                     and   a.trans_flag = 1
    //                                     group by b.prod_id,a.ro_no,b.unit");

    //     return $query->result();
    // }
    /**************************************************** */
    public function f_get_purchase_rowiseall($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select a.prod_id,sum(a.qty)qty,b.unit,b.qty_per_bag,
    round(sum(if(b.unit=2,a.qty/1000,if(b.unit=1,a.qty,if(b.unit=4,a.qty/10,
                if(b.unit=6,a.qty/10000, 0))))),3) tot_pur, round(sum(if(b.unit=5,a.qty/1000,if(b.unit=3,a.qty,0))),3)lqd_tot_pur
                                from td_purchase a ,mm_product b
                                where br        = $branch
                                and a.prod_id=b.prod_id
                                and   a.trans_dt between '$frmDt' and '$toDt'
                                and   a.trans_flag = 1
                                group by a.prod_id,b.unit");

        return $query->result();
    }
    /******************************************* */

    public function f_get_yrwisecompwisesale($frmyr, $to_yr)
    {
        $query  = $this->db->query("select  fin_yr,
        sum(IFFCO_QTY)IFFCO_QTY,sum(IFFCO_LQQTY)IFFCO_LQQTY,sum(IFFCO_VALUE)IFFCO_VALUE,
        sum(KRIBCO_QTY)KRIBCO_QTY,sum(KRIBCO_LQQTY)KRIBCO_LQQTY,sum(KRIBCO_VALUE)KRIBCO_VALUE,
        sum(IPL_QTY)IPL_QTY, sum(IPL_LQQTY)IPL_LQQTY,sum(IPL_VALUE)IPL_VALUE,
        sum(CIL_QTY)CIL_QTY,sum(CIL_LQQTY)CIL_LQQTY,sum(CIL_VALUE)CIL_VALUE,
        sum(KCFL_QTY)KCFL_QTY, sum(KCFL_LQQTY)KCFL_LQQTY,sum(KCFL_VALUE)KCFL_VALUE,
        sum(JCF_QTY)JCF_QTY,sum(JCF_LQQTY)JCF_LQQTY,sum(JCF_VALUE)JCF_VALUE,
        sum(MIPL_QTY)MIPL_QTY,sum(MIPL_LQQTY)MIPL_LQQTY,sum(MIPL_VALUE)MIPL_VALUE,
        sum(CCFL_QTY)CCFL_QTY,sum(CCFL_LQQTY)CCFL_LQQTY,sum(CCFL_VALUE)CCFL_VALUE,
        sum(HURL_QTY)HURL_QTY,sum(HURL_LQQTY)HURL_LQQTY,sum(HURL_VALUE)HURL_VALUE,
        sum(KFL_QTY)KFL_QTY,sum(KFL_LQQTY)KFL_LQQTY,sum(KFL_VALUE)KFL_VALUE,
        sum(MFCL_QTY)MFCL_QTY,sum(MFCL_LQQTY)MFCL_LQQTY,sum(MFCL_VALUE)MFCL_VALUE,
        sum(NFL_QTY)NFL_QTY,sum(NFL_LQQTY)NFL_LQQTY,sum(NFL_VALUE)NFL_VALUE
                                    from(
                                    SELECT b.fin_yr, if(c.comp_id=1,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                    END ),3),0)IFFCO_QTY,
                                    if(c.comp_id=1,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)IFFCO_LQQTY,
                                if(c.comp_id=1,sum(a.tot_amt) ,0)IFFCO_VALUE,
                                    if(c.comp_id=2,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KRIBCO_QTY,
                                
                                    if(c.comp_id=2,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)KRIBCO_LQQTY,
                                    if(c.comp_id=2,sum(a.tot_amt) ,0)KRIBCO_VALUE,

                                    if(c.comp_id=3,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)IPL_QTY, 
                                    if(c.comp_id=3,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)IPL_LQQTY,
                                    if(c.comp_id=3,sum(a.tot_amt) ,0)IPL_VALUE,

                                    if(c.comp_id=6,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)JCF_QTY,
                                    if(c.comp_id=6,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)JCF_LQQTY, if(c.comp_id=6,sum(a.tot_amt) ,0)JCF_VALUE,
                                    if(c.comp_id=7,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)MIPL_QTY,
                                if(c.comp_id=7,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)MIPL_LQQTY,if(c.comp_id=7,sum(a.tot_amt) ,0)MIPL_VALUE,
                                    if(c.comp_id=5,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KCFL_QTY,
                                if(c.comp_id=5,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)KCFL_LQQTY,if(c.comp_id=5,sum(a.tot_amt) ,0)KCFL_VALUE,
                                    if(c.comp_id=4,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)CIL_QTY,
                                if(c.comp_id=4,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)CIL_LQQTY,if(c.comp_id=4,sum(a.tot_amt) ,0)CIL_VALUE,
                                if(c.comp_id=10,round(sum(CASE
                                WHEN a.unit = 1 THEN a.qty
                                WHEN a.unit = 2 THEN a.qty/1000
                                WHEN a.unit = 4 THEN a.qty/10
                                WHEN a.unit = 6 THEN a.qty/10000
                                ELSE 0
                            END ),3),0)CCFL_QTY,
                            if(c.comp_id=10,round(sum(CASE
                            WHEN a.unit = 3 THEN a.qty
                            WHEN a.unit = 5 THEN a.qty/1000
                            ELSE 0
                            END ),3),0)CCFL_LQQTY,if(c.comp_id=10,sum(a.tot_amt) ,0)CCFL_VALUE,
                            if(c.comp_id=11,round(sum(CASE
                                WHEN a.unit = 1 THEN a.qty
                                WHEN a.unit = 2 THEN a.qty/1000
                                WHEN a.unit = 4 THEN a.qty/10
                                WHEN a.unit = 6 THEN a.qty/10000
                                ELSE 0
                            END ),3),0)HURL_QTY,
                            if(c.comp_id=11,round(sum(CASE
                            WHEN a.unit = 3 THEN a.qty
                            WHEN a.unit = 5 THEN a.qty/1000
                            ELSE 0
                            END ),3),0)HURL_LQQTY,
                            if(c.comp_id=11,sum(a.tot_amt) ,0)HURL_VALUE,
                            if(c.comp_id=13,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)NFL_QTY, 
                                    if(c.comp_id=13,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)NFL_LQQTY,
                                    if(c.comp_id=13,sum(a.tot_amt) ,0)NFL_VALUE,
                            if(c.comp_id=8,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KFL_QTY,
                                if(c.comp_id=8,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)KFL_LQQTY,if(c.comp_id=8,sum(a.tot_amt) ,0)KFL_VALUE,
                                        if(c.comp_id=9,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)MFCL_QTY,
                                if(c.comp_id=9,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)MFCL_LQQTY,if(c.comp_id=9,sum(a.tot_amt) ,0)MFCL_VALUE
                                    FROM td_sale  a ,md_fin_year b ,mm_company_dtls c
                                    WHERE a.fin_yr=b.sl_no

                                    and b.sl_no between $frmyr and $to_yr
                                    AND c.comp_id=a.comp_id
                                    GROUP by a.fin_yr,c.comp_id)a
                                    group by fin_yr");


        return $query->result();
    }

    public function getCumulativePurchase($companyId, $productId = null) {
        $db = $this->db; // or your DB connection
    
        $sql = "SELECT SUM(purchase_qty) AS total_qty
                FROM td_purchase_temp
                WHERE comp_id = ?";
    
        $params = [$companyId];
    
        if ($productId) {
            $sql .= " AND product_id = ?";
            $params[] = $productId;
        }
    
        $query = $db->prepare($sql);
        $query->execute($params);
    
        $result = $query->fetch(PDO::FETCH_ASSOC);
    
        return $result['total_qty'] ?? 0;
    }
    
///************************************* */
public function f_get_prodcompwisesale($frm_dt, $to_dt)
    {
        $query  = $this->db->query("select  prod_desc,
        sum(IFFCO_QTY)IFFCO_QTY,sum(IFFCO_LQQTY)IFFCO_LQQTY,sum(IFFCO_VALUE)IFFCO_VALUE,
        sum(KRIBCO_QTY)KRIBCO_QTY,sum(KRIBCO_LQQTY)KRIBCO_LQQTY,sum(KRIBCO_VALUE)KRIBCO_VALUE,
        sum(IPL_QTY)IPL_QTY, sum(IPL_LQQTY)IPL_LQQTY,sum(IPL_VALUE)IPL_VALUE,
        sum(CIL_QTY)CIL_QTY,sum(CIL_LQQTY)CIL_LQQTY,sum(CIL_VALUE)CIL_VALUE,
        sum(KCFL_QTY)KCFL_QTY, sum(KCFL_LQQTY)KCFL_LQQTY,sum(KCFL_VALUE)KCFL_VALUE,
        sum(JCF_QTY)JCF_QTY,sum(JCF_LQQTY)JCF_LQQTY,sum(JCF_VALUE)JCF_VALUE,
        sum(MIPL_QTY)MIPL_QTY,sum(MIPL_LQQTY)MIPL_LQQTY,sum(MIPL_VALUE)MIPL_VALUE,
        sum(CCFL_QTY)CCFL_QTY,sum(CCFL_LQQTY)CCFL_LQQTY,sum(CCFL_VALUE)CCFL_VALUE,
        sum(HURL_QTY)HURL_QTY,sum(HURL_LQQTY)HURL_LQQTY,sum(HURL_VALUE)HURL_VALUE,
        sum(KFL_QTY)KFL_QTY,sum(KFL_LQQTY)KFL_LQQTY,sum(KFL_VALUE)KFL_VALUE,
        sum(MFCL_QTY)MFCL_QTY,sum(MFCL_LQQTY)MFCL_LQQTY,sum(MFCL_VALUE)MFCL_VALUE,
        sum(NFL_QTY)NFL_QTY,sum(NFL_LQQTY)NFL_LQQTY,sum(NFL_VALUE)NFL_VALUE
                                    from(
                                    SELECT b.PROD_DESC, if(c.comp_id=1,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                    END ),3),0)IFFCO_QTY,
                                    if(c.comp_id=1,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)IFFCO_LQQTY,
                                if(c.comp_id=1,sum(a.tot_amt) ,0)IFFCO_VALUE,
                                    if(c.comp_id=2,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KRIBCO_QTY,
                                
                                    if(c.comp_id=2,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)KRIBCO_LQQTY,
                                    if(c.comp_id=2,sum(a.tot_amt) ,0)KRIBCO_VALUE,

                                    if(c.comp_id=3,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)IPL_QTY, 
                                    if(c.comp_id=3,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)IPL_LQQTY,
                                    if(c.comp_id=3,sum(a.tot_amt) ,0)IPL_VALUE,

                                    if(c.comp_id=6,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)JCF_QTY,
                                    if(c.comp_id=6,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)JCF_LQQTY, if(c.comp_id=6,sum(a.tot_amt) ,0)JCF_VALUE,
                                    if(c.comp_id=7,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)MIPL_QTY,
                                if(c.comp_id=7,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)MIPL_LQQTY,if(c.comp_id=7,sum(a.tot_amt) ,0)MIPL_VALUE,
                                    if(c.comp_id=5,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KCFL_QTY,
                                if(c.comp_id=5,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)KCFL_LQQTY,if(c.comp_id=5,sum(a.tot_amt) ,0)KCFL_VALUE,
                                    if(c.comp_id=4,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)CIL_QTY,
                                if(c.comp_id=4,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)CIL_LQQTY,if(c.comp_id=4,sum(a.tot_amt) ,0)CIL_VALUE,
                                if(c.comp_id=10,round(sum(CASE
                                WHEN a.unit = 1 THEN a.qty
                                WHEN a.unit = 2 THEN a.qty/1000
                                WHEN a.unit = 4 THEN a.qty/10
                                WHEN a.unit = 6 THEN a.qty/10000
                                ELSE 0
                            END ),3),0)CCFL_QTY,
                            if(c.comp_id=10,round(sum(CASE
                            WHEN a.unit = 3 THEN a.qty
                            WHEN a.unit = 5 THEN a.qty/1000
                            ELSE 0
                            END ),3),0)CCFL_LQQTY,if(c.comp_id=10,sum(a.tot_amt) ,0)CCFL_VALUE,
                            if(c.comp_id=11,round(sum(CASE
                                WHEN a.unit = 1 THEN a.qty
                                WHEN a.unit = 2 THEN a.qty/1000
                                WHEN a.unit = 4 THEN a.qty/10
                                WHEN a.unit = 6 THEN a.qty/10000
                                ELSE 0
                            END ),3),0)HURL_QTY,
                            if(c.comp_id=11,round(sum(CASE
                            WHEN a.unit = 3 THEN a.qty
                            WHEN a.unit = 5 THEN a.qty/1000
                            ELSE 0
                            END ),3),0)HURL_LQQTY,
                            if(c.comp_id=11,sum(a.tot_amt) ,0)HURL_VALUE,
                            if(c.comp_id=13,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)NFL_QTY, 
                                    if(c.comp_id=13,round(sum(CASE
                                    WHEN a.unit = 3 THEN a.qty
                                    WHEN a.unit = 5 THEN a.qty/1000
                                    ELSE 0
                                    END ),3),0)NFL_LQQTY,
                                    if(c.comp_id=13,sum(a.tot_amt) ,0)NFL_VALUE,
                            if(c.comp_id=8,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)KFL_QTY,
                                if(c.comp_id=8,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)KFL_LQQTY,if(c.comp_id=8,sum(a.tot_amt) ,0)KFL_VALUE,
                                        if(c.comp_id=9,round(sum(CASE
                                    WHEN a.unit = 1 THEN a.qty
                                    WHEN a.unit = 2 THEN a.qty/1000
                                    WHEN a.unit = 4 THEN a.qty/10
                                    WHEN a.unit = 6 THEN a.qty/10000
                                    ELSE 0
                                END ),3),0)MFCL_QTY,
                                if(c.comp_id=9,round(sum(CASE
                                WHEN a.unit = 3 THEN a.qty
                                WHEN a.unit = 5 THEN a.qty/1000
                                ELSE 0
                                END ),3),0)MFCL_LQQTY,if(c.comp_id=9,sum(a.tot_amt) ,0)MFCL_VALUE
                                    FROM td_sale  a ,mm_product b ,mm_company_dtls c
                                    WHERE  a.do_dt between '$frm_dt' and '$to_dt'
                                    AND c.comp_id=a.comp_id
                                        and a.prod_id=b.PROD_ID
                                        and a.comp_id=b.COMPANY
                                        and b.COMPANY=c.COMP_ID
                                    GROUP by b.PROD_DESC,c.comp_id)a
                                    group by PROD_DESC");


        return $query->result();
    }

///****************************************** */
    public function f_get_yrwisesale($frmyr, $to_yr)
    {

        $query  = $this->db->query("SELECT b.fin_yr,c.district_name, 
    round(sum(CASE
            WHEN a.unit = 1 THEN a.qty
            WHEN a.unit = 2 THEN a.qty/1000
            WHEN a.unit = 4 THEN a.qty/10
            WHEN a.unit = 6 THEN a.qty/10000
            ELSE 0
        END ),3)sldqty,
round(sum(CASE
    WHEN a.unit = 3 THEN a.qty
    WHEN a.unit = 5 THEN a.qty/1000
    ELSE 0
END ),3)lqdqty,
    sum(a.tot_amt) tot_amt
    FROM td_sale  a ,md_fin_year b ,md_district c
    where a.fin_yr=b.sl_no
    and c.district_code=a.br_cd
    and b.sl_no between $frmyr and $to_yr
    group by a.fin_yr,c.district_name
    order by c.district_name, b.fin_yr");


        return $query->result();
    }
    /**************************************************** */


    public function f_get_sale($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select b.prod_id, ifnull(sum(a.qty),0)qty,b.unit
                                        from td_sale a,mm_product b
                                        where a.br_cd	    = $branch
                                        and a.prod_id=b.prod_id
                                        and   a.do_dt between '$frmDt' and '$toDt'
                                        group by b.prod_id,b.unit");

        return $query->result();
    }

    public function f_get_sale_all($frmDt, $toDt)
    {
        // $query  = $this->db->query("select prod_id, ifnull(sum(qty),0)tot_sale
        //                             from td_sale
        //                             where br_cd	    = $branch
        //                             and   do_dt between '$frmDt' and '$toDt'
        //                             group by prod_id");



        $query  = $this->db->query("select c.district_name, sum(a.qty)qty,round(sum(if(b.unit=2,a.qty/1000,if(b.unit=1,a.qty,if(b.unit=4,a.qty/10,
                                        if(b.unit=6,a.qty/10000, 0))))),3)sld_tot_sale,
                                        round(sum(if(b.unit=5,a.qty/1000,if(b.unit=3,a.qty,0))),3)lqd_tot_sale
                                        from td_sale a,mm_product b,md_district c
                                        where a.prod_id=b.prod_id
                                        and a.unit=b.unit
                                        and  a.do_dt between '$frmDt' and '$toDt'
                                        and a.br_cd=c.district_code
                                        group by c.district_name
                                        ");

        return $query->result();
    }


   
    public function f_get_sale_rowiseall($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select a.prod_id,ifnull(sum(a.qty),0)qty,b.unit,b.qty_per_bag,
            round(sum(if(b.unit=2,a.qty/1000,if(b.unit=1,a.qty,if(b.unit=4,a.qty/10,
                if(b.unit=6,a.qty/10000, 0))))),3) tot_sale,round(sum(if(b.unit=5,a.qty/1000,if(b.unit=3,a.qty,0))),3)lqd_tot_sale
                                        from td_sale a,mm_product b
                                        where a.br_cd     = $branch
                                        and a.prod_id=b.prod_id
                                        and   a.do_dt between '$frmDt' and '$toDt'
                                        group by a.prod_id,b.unit");

        return $query->result();
    }

    public function f_get_op_dt($fin_yr){
        // $data=$this->db->query("select from md_fin_year where sl_no=$fin_yr");
        $query  = $this->db->query("select fin_start from md_fin_year where sl_no=$fin_yr");
        return $query->row();

    }
//==============================Branchwise Purchase Report at HO (individual and all branch)===========================
    public function pc($from_dt,$to_dt,$branch,$company)
    {

        $data=$this->db->query('select f.district_name,a.trans_dt,a.ro_no ro_no,a.ro_dt ro_dt,a.invoice_no,b.prod_id,a.invoice_dt invoice_dt,a.net_amt,
                                       a.qty qty,a.retlr_margin retlr_margin,d.soc_name,a.spl_rebt spl_rebt,a.rbt_add rbt_add,a.rbt_less rbt_less,a.rnd_of_add,a.rnd_of_less rnd_of_less,a.add_adj_amt,a.less_adj_amt,
                                       a.unit,a.stock_qty,a.rate,a.base_price,a.no_of_bags,a.cgst,a.sgst,a.tot_amt,
                                       c.short_name,b.PROD_DESC,a.trad_margin,a.oth_dis,a.frt_subsidy,b.unit,b.HSN_CODE,
                                       if(a.adv_status="Y","With advance","without advance")as adv_flag,advance_receipt_no
                                from td_purchase a,mm_product b,mm_company_dtls c,mm_ferti_soc d,md_district f
                                where  a.prod_id = b.PROD_ID
                                and    a.comp_id = c.COMP_ID
                                and    a.stock_point=d.soc_id
                                and    d.district=f.district_code
                                and    a.br      = '.$branch.'
                                and    a.comp_id = '.$company.'
                                and    a.trans_dt between "'.$from_dt.'" and "'.$to_dt.'"
                                and    a.trans_flag = 1');
       
        return $data->result();
        
    }
    public function pc_all($from_dt,$to_dt){
        $data=$this->db->query('select f.district_name,a.trans_dt,a.ro_no ro_no,a.ro_dt ro_dt,a.invoice_no,b.prod_id,a.invoice_dt invoice_dt,a.net_amt,
                a.qty qty,a.retlr_margin retlr_margin,d.soc_name,a.spl_rebt spl_rebt,a.rbt_add rbt_add,a.rbt_less rbt_less,a.rnd_of_add,a.rnd_of_less rnd_of_less,a.add_adj_amt,a.less_adj_amt,
                a.unit,a.stock_qty,a.rate,a.base_price,a.no_of_bags,a.cgst,a.sgst,a.tot_amt,
                CONCAT(c.COMP_NAME," - ",c.GST_NO) as short_name ,b.PROD_DESC,a.trad_margin,a.oth_dis,a.frt_subsidy,b.unit,b.HSN_CODE,
                if(a.adv_status="Y","With advance","without advance")as adv_flag,advance_receipt_no
                from td_purchase a,mm_product b,mm_company_dtls c,mm_ferti_soc d,md_district f
                where  a.prod_id = b.PROD_ID
                and    a.comp_id = c.COMP_ID
                and    a.stock_point=d.soc_id
                and    d.district=f.district_code
                and    a.trans_dt between "'.$from_dt.'" and "'.$to_dt.'"
                and    a.trans_flag = 1');
                        
        return $data->result();
    
    } 
    public function pcn($from_dt,$to_dt,$company)
    {

        $data=$this->db->query('select f.district_name,a.trans_dt,a.ro_no ro_no,a.ro_dt ro_dt,a.invoice_no,b.prod_id,a.invoice_dt invoice_dt,a.net_amt,
                a.qty qty,a.retlr_margin retlr_margin,d.soc_name,a.spl_rebt spl_rebt,a.rbt_add rbt_add,a.rbt_less rbt_less,a.rnd_of_add,a.rnd_of_less rnd_of_less,a.add_adj_amt,a.less_adj_amt,
                a.unit,a.stock_qty,a.rate,a.base_price,a.no_of_bags,a.cgst,a.sgst,a.tot_amt,
                c.short_name,b.PROD_DESC,a.trad_margin,a.oth_dis,a.frt_subsidy,b.unit,b.HSN_CODE,
                if(a.adv_status="Y","With advance","without advance")as adv_flag,advance_receipt_no
                from td_purchase a,mm_product b,mm_company_dtls c,mm_ferti_soc d,md_district f
                where  a.prod_id = b.PROD_ID
                and    a.comp_id = c.COMP_ID
                and    a.stock_point=d.soc_id
                and    d.district=f.district_code
                and    a.comp_id = '.$company.'
                and    a.trans_dt between "'.$from_dt.'" and "'.$to_dt.'"
                and    a.trans_flag = 1');
                        
        return $data->result();
    }
    public function pc_branch($from_dt,$to_dt,$branch)
    { 
        $data=$this->db->query('select f.district_name,a.trans_dt,a.ro_no ro_no,a.ro_dt ro_dt,a.invoice_no,b.prod_id,a.invoice_dt invoice_dt,a.net_amt,
        a.qty qty,a.retlr_margin retlr_margin,d.soc_name,a.spl_rebt spl_rebt,a.rbt_add rbt_add,a.rbt_less rbt_less,a.rnd_of_add,a.rnd_of_less rnd_of_less,a.add_adj_amt,a.less_adj_amt,
        a.unit,a.stock_qty,a.rate,a.base_price,a.no_of_bags,a.cgst,a.sgst,a.tot_amt,
        c.short_name,b.PROD_DESC,a.trad_margin,a.oth_dis,a.frt_subsidy,b.unit,b.HSN_CODE,
        if(a.adv_status="Y","With advance","without advance")as adv_flag,
        advance_receipt_no
 from td_purchase a,mm_product b,mm_company_dtls c,mm_ferti_soc d,md_district f
 where  a.prod_id = b.PROD_ID
 and    a.comp_id = c.COMP_ID
 and    a.stock_point=d.soc_id
 and    d.district=f.district_code
 and    a.br      = '.$branch.'
 and    a.trans_dt between "'.$from_dt.'" and "'.$to_dt.'"
 and    a.trans_flag = 1');

return $data->result();

    }

// ============================End Branchwise Purchase Report at HO (individual and all branch)====================== 

    public function f_get_hsn_gst($frmDt, $toDt)
    {
        
        $query  = $this->db->query("select  d.unit_name,sum(a.qty) as qty,
        (select  hsn_code from mm_product where prod_id=b.prod_id)hsn_code,
        sum(a.round_tot_amt)as sale_tot_amt,a.unit,  (select  gst_rt from mm_product where prod_id=b.prod_id) as GST_RT,
        sum(a.cgst) sale_cgst,sum(a.sgst) sale_sgst,sum(a.taxable_amt) taxable_amt ,
        (select  qty_per_bag from mm_product where prod_id=b.prod_id) as qty_per_bag
        from td_sale a,td_purchase b,mm_unit d
        where a.sale_ro=b.ro_no
        and a.unit=d.id 
        and a.gst_type_flag='Y'
        and a.do_dt between '$frmDt' and '$toDt' 
        group by GST_RT,unit_name,hsn_code;
        ");

        return $query->result();
    }
    /**** */
    public function f_get_hsn_gstb2c($frmDt, $toDt)
    {
        
        $query  = $this->db->query("select  d.unit_name,sum(a.qty) as qty,
        (select  hsn_code from mm_product where prod_id=b.prod_id)hsn_code,
        sum(a.round_tot_amt)as sale_tot_amt,a.unit,  (select  gst_rt from mm_product where prod_id=b.prod_id) as GST_RT,
        sum(a.cgst) sale_cgst,sum(a.sgst) sale_sgst,sum(a.taxable_amt) taxable_amt ,
        (select  qty_per_bag from mm_product where prod_id=b.prod_id) as qty_per_bag
        from td_sale a,td_purchase b,mm_unit d
        where a.sale_ro=b.ro_no
        and a.unit=d.id 
        and a.gst_type_flag='N'
        and a.do_dt between '$frmDt' and '$toDt' 
        group by GST_RT,unit_name,hsn_code;
        ");

        return $query->result();
    }
    /**** */
    public function f_pur_hsn_gst($frmDt, $toDt)
    {
        $query  = $this->db->query("select  c.prod_desc,c.hsn_code, d.unit_name,c.qty_per_bag,c.GST_RT,c.unit,c.prod_id,sum(a.qty) as qty,sum(a.tot_amt)as  pur_tot_amt,
        sum(a.cgst) pur_cgst,sum(a.sgst) pur_sgst,sum(a.net_amt) taxable_amt
        from td_purchase a,mm_product c,mm_unit d
        where   a.prod_id=c.prod_id
        and c.unit=d.id
        and  a.trans_dt between '$frmDt' and '$toDt'
        group by c.prod_desc,c.hsn_code ,d.unit_name,c.qty_per_bag,c.unit,c.prod_id");

        return $query->result();
    }
    public function f_get_gst($frmDt, $toDt)
    {
        $query  = $this->db->query("select  c.soc_name,a.trans_do,a.gst_type_flag,a.ack_dt as do_dt,a.round_tot_amt sale_tot_amt,c.gstin,
                                       a.cgst sale_cgst,a.sgst sale_sgst,b.cgst pur_cgst,b.sgst pur_sgst,a.taxable_amt   taxable_amt,
                                        a.cgst -b.cgst diff_cgst,a.sgst-b.sgst diff_sgst,
                                        (select  gst_rt from mm_product where prod_id=b.prod_id) as gst_rt
                                        from td_sale a,td_purchase b,mm_ferti_soc c
                                        where  a.sale_ro=b.ro_no
                                        and  a.soc_id=c.soc_id
                                        and  CAST(a.ack_dt AS DATE) between '$frmDt' and '$toDt'
                                       order by a.ack_dt ");

        return $query->result();
    }

    public function f_get_gst_b_to_c($frmDt, $toDt)
    {
        $query  = $this->db->query("select  c.soc_name,a.trans_do,a.gst_type_flag,a.do_dt,a.round_tot_amt sale_tot_amt,c.gstin,
                                       a.cgst sale_cgst,a.sgst sale_sgst,b.cgst pur_cgst,b.sgst pur_sgst,a.taxable_amt   taxable_amt,
                                        a.cgst -b.cgst diff_cgst,a.sgst-b.sgst diff_sgst,
                                        (select  gst_rt from mm_product where prod_id=b.prod_id) as gst_rt
                                        from td_sale a,td_purchase b,mm_ferti_soc c
                                        where  a.sale_ro=b.ro_no
                                        and  a.soc_id=c.soc_id
                                        and a.gst_type_flag='N'
                                        and  a.do_dt between '$frmDt' and '$toDt'
                                       order by a.do_dt ");

        return $query->result();
    }
    public function f_get_purchaserep($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select a.ro_no,a.ro_dt,a.invoice_no,a.invoice_dt,a.qty,a.retlr_margin,a.less_adj_amt,
                                        a.spl_rebt,a.rbt_add,a.rbt_less,a.rnd_of_add,a.rnd_of_less,b.qty_per_bag,
                                        b.unit,a.stock_qty,a.rate,a.base_price,a.no_of_bags,a.cgst,a.sgst,a.tot_amt,
                                        c.short_name,b.PROD_DESC,a.trad_margin,a.oth_dis,a.frt_subsidy,d.soc_name
                                        from td_purchase a,mm_product b,mm_company_dtls c,mm_ferti_soc d
                                        where  a.prod_id = b.PROD_ID
                                        and    a.comp_id = c.COMP_ID
                                        and    a.stock_point=d.soc_id
                                        and    a.br        = '$branch'
                                        and    a.trans_dt between '$frmDt' and '$toDt'
                                        and    a.trans_flag = 1
                                        order by  c.short_name, a.ro_dt ");
        return $query->result();
    }

    public function f_get_sales($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("select a.trans_do,a.do_dt,a.trans_type,a.sale_ro,a.qty,a.soc_id,b.unit,b.qty_per_bag,
                                               a.sale_rt,a.taxable_amt,a.cgst,a.sgst,a.dis,a.tot_amt,c.short_name,b.PROD_DESC

                                        from td_sale a,mm_product b,mm_company_dtls c
                                        where  a.prod_id = b.PROD_ID
                                        and    a.comp_id = c.COMP_ID
                                       
                                        and    a.br_cd   = '$branch'
                                        and    a.do_dt between '$frmDt' and '$toDt'
                                        order by c.short_name, a.do_dt");

        return $query->result();
    }

    public function f_get_crngstreg($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("SELECT a.do_dt,b.soc_name,b.gstin,a.trans_do,a.taxable_amt,a.cgst,a.sgst,a.tot_amt,c.gst_rt rate 
                                        FROM   td_sale_cancel a ,mm_ferti_soc b,mm_product c
                                        WHERE  a.cnl_flag='CRN'
                                        and    a.soc_id=b.soc_id
                                        and a.prod_id=c.prod_id
                                        and    a.do_dt between '$frmDt' and '$toDt'
                                        order by  a.do_dt");

        return $query->result();
    }

    public function f_get_crngstunreg($branch, $frmDt, $toDt)
    {
        $query  = $this->db->query("SELECT a.do_dt,b.soc_name,b.gstin,a.trans_do,a.taxable_amt,a.cgst,a.sgst,a.tot_amt,c.gst_rt rate 
                                        FROM   td_sale_cancel a ,mm_ferti_soc b,mm_product c
                                        WHERE  a.cnl_flag='INV'
                                        and    a.soc_id=b.soc_id
                                        and    a.prod_id=c.prod_id
                                        and    a.do_dt between '$frmDt' and '$toDt'
                                        order by  a.do_dt");

        return $query->result();
    }

//////
public function f_get_gstrb2b( $frmDt, $toDt)
    {
        $query  = $this->db->query(" SELECT count(*)no_of_b2b,ifnull(sum(a.taxable_amt),0)taxable_amt,ifnull(sum(a.cgst),0)cgst,ifnull(sum(a.sgst),0)sgst,ifnull(sum(a.tot_amt),0)tot_amt 
                                        FROM   td_sale a 
                                        WHERE  a.gst_type_flag='Y'
                                       and    a.do_dt between '$frmDt' and '$toDt'");

        return $query->result();
    }

    public function f_get_gstrb2c( $frmDt, $toDt)
    {
        $query  = $this->db->query("SELECT count(*)no_of_b2b,ifnull(sum(a.taxable_amt),0)taxable_amt,ifnull(sum(a.cgst),0)cgst,ifnull(sum(a.sgst),0)sgst,ifnull(sum(a.tot_amt),0)tot_amt 
                                    FROM   td_sale a 
                                    WHERE  a.gst_type_flag='N'
                                    and    a.do_dt between '$frmDt' and '$toDt'");

        return $query->result();
    }
    public function f_get_tot_tax( $frmDt, $toDt)
    {
        // $db2 = $this->load->database('findb', TRUE);
        
        $db2 = $this->load->database('findb', TRUE);
        
            $data   =   $db2->query("
                                    select count(*) no_of_b2b ,ifnull(sum(taxable_amt),0)taxable_amt,ifnull(sum(cgst_amt),0)cgst,ifnull(sum(sgst_amt),0)sgst,ifnull(sum(total_amt),0)total_amt
                                    from td_rent_collection
                                    where trans_dt  between '$frmDt' and '$toDt'
                                    union
                                    select count(*) no_of_rent ,ifnull(sum(taxable_amt),0)taxable_amt,ifnull(sum(cgst_amt),0)cgst_amt,ifnull(sum(sgst_amt),0)sgst_amt,ifnull(sum(total_amt),0)total_amt
                                    from td_htc_rent_collection
                                    where trans_dt  between '$frmDt' and '$toDt'
                                    ");

        return $data->result();
    }

///////

    public function p_soc_wise_sale($all_data)
    {

        try {
            $this->db->reconnect();

            $sql = "CALL `p_soc_wise_sale`(?,?,?,?)";

            $data_w = $this->db->query($sql, $all_data);
            // echo $this->db->last_query();
            // die();
            //              
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $data_w->result();
    }
    /***************************************** */

    public function p_psoc_wise_sale($all_data)
    {

        try {
            $this->db->reconnect();

            $sql = "CALL `p_psoc_wise_sale`(?,?,?,?)";

            $data_w = $this->db->query($sql, $all_data);
            // echo $this->db->last_query();
            // die();
            //              
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $data_w->result();
    }

    /************************Delivery register Society Wise*********** */
    public function p_delivery_reg($frm_dt, $to_dt, $br_cd, $soc_id)
    {

    //     $query  = $this->db->query("SELECT a.do_dt,a.trans_do,a.prod_id,b.prod_desc,a.sale_ro,a.qty,a.soc_id,c.soc_name,b.unit,b.qty_per_bag,
    // (select distinct  paid_id from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and soc_id=$soc_id) as paid_id,(select distinct  paid_dt from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and soc_id=$soc_id) as paid_dt,
    // (select ro_dt from td_purchase where ro_no=a.sale_ro and br=$br_cd) ro_dt,
    // (select   ifnull(sum(paid_amt),0) from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and soc_id=$soc_id) as paid_amt
    // FROM  td_sale a,mm_product b ,mm_ferti_soc c
    // WHERE a.prod_id=b.prod_id
    // and a.soc_id=c.soc_id
    // and a.br_cd=$br_cd and a.soc_id=$soc_id
    // and a.do_dt between '$frm_dt' and '$to_dt'");

    $query  = $this->db->query(" SELECT 
    a.do_dt,
    a.trans_do,
    a.prod_id,
    b.prod_desc,
    a.sale_ro,
    a.qty,
    a.soc_id,
    c.soc_name,
    b.unit,
    b.qty_per_bag,

    MAX(p.paid_id)  AS paid_id,
    MAX(p.paid_dt)  AS paid_dt,
    IFNULL(SUM(p.paid_amt), 0) AS paid_amt,

    MAX(tp.ro_dt) AS ro_dt

FROM td_sale a

JOIN mm_product b 
    ON a.prod_id = b.prod_id

JOIN mm_ferti_soc c 
    ON a.soc_id = c.soc_id

LEFT JOIN tdf_payment_recv p 
    ON p.sale_invoice_no = a.trans_do 
    AND p.branch_id = $br_cd 
    AND p.soc_id = $soc_id

LEFT JOIN td_purchase tp 
    ON tp.ro_no = a.sale_ro 
    AND tp.br = $br_cd

WHERE 
    a.br_cd =  $br_cd 
    AND a.soc_id = $soc_id 
    AND a.do_dt BETWEEN '$frm_dt' and '$to_dt'

GROUP BY 
    a.do_dt,
    a.trans_do,
    a.prod_id,
    b.prod_desc,
    a.sale_ro,
    a.qty,
    a.soc_id,
    c.soc_name,
    b.unit,
    b.qty_per_bag  
ORDER BY `ro_dt` DESC");
        return $query->result();
    }
    /*********************************** */

    public function f_br_crnote($frm_dt, $to_dt, $br_cd, $comp_id, $catg)
    {


        $query  = $this->db->query(" Select a.trans_dt,e.ro_dt,a.ro,a.tot_amt,f.comp_name,g.cat_desc,h.district_name,b.soc_name,a.comp_adjflag
FROM tdf_dr_cr_note a ,td_purchase e,mm_company_dtls f,mm_cr_note_category g,md_district h,mm_ferti_soc b
 WHERE  a.ro=e.ro_no
 and a.soc_id=b.soc_id
and a.catg=$catg
and a.branch_id=$br_cd
and a.branch_id=h.district_code
and a.comp_id=f.comp_id
and a.catg=g.sl_no
and a.note_type='D'
 and a.fwd_flag='Y' 
and a.trans_flag='R'
and a.comp_adjflag='N'
and a.comp_id=$comp_id
and e.ro_dt between '$frm_dt' and '$to_dt'");

        return $query->result();
    }



    /*********************************** */
    /*************************************************************************** */
    public function f_adj_crnote_rep($frm_dt, $to_dt, $br_cd, $comp_id, $catg)
    {


        $query  = $this->db->query(" Select a.trans_dt,e.ro_dt,a.ro,a.tot_amt,f.comp_name,g.cat_desc,h.district_name,b.soc_name,a.comp_adjflag
FROM tdf_dr_cr_note a ,td_purchase e,mm_company_dtls f,mm_cr_note_category g,md_district h,mm_ferti_soc b
 WHERE  a.ro=e.ro_no
 and a.soc_id=b.soc_id
and a.catg=$catg
and a.branch_id=$br_cd
and a.branch_id=h.district_code
and a.comp_id=f.comp_id
and a.catg=g.sl_no
and a.note_type='D'
 and a.fwd_flag='Y' 
and a.trans_flag='R'
and a.comp_adjflag='Y'
and a.comp_id=$comp_id
and e.ro_dt between '$frm_dt' and '$to_dt'");

        return $query->result();
    }
    /****************************/
    public function f_cr_rep_ho($comp_id, $frm_dt, $to_dt)
    {


        $query  = $this->db->query(" Select a.trans_dt,a.ro,a.tot_amt,f.comp_name,g.cat_desc,h.district_name,a.comp_adjflag,a.catg
FROM tdf_dr_cr_note a ,mm_company_dtls f,mm_cr_note_category g,md_district h
 WHERE   a.branch_id=h.district_code
and a.comp_id=f.comp_id
and a.catg=g.sl_no
and a.note_type='C'
 and a.fwd_flag='N' 
and a.trans_flag='R'
and a.comp_adjflag='N'
and a.comp_id=$comp_id
and a.trans_dt between '$frm_dt' and '$to_dt'");

        return $query->result();
    }


    /*********************************** */
    public function f_crsumm_rep_ho($frm_dt, $to_dt)
    {

        $query  = $this->db->query(" Select sum(a.tot_amt)tot_amt,f.comp_name,h.district_name
FROM tdf_dr_cr_note a ,mm_company_dtls f,mm_cr_note_category g,md_district h
WHERE   a.branch_id=h.district_code
and a.comp_id=f.comp_id
and a.catg=g.sl_no
and a.note_type='D'
and a.fwd_flag='Y' 
and a.trans_flag='R'
and a.comp_adjflag='N'
and a.trans_dt between '$frm_dt' and '$to_dt'
group by f.comp_name,h.district_name
order by h.district_name,f.comp_name,a.trans_dt");

        return $query->result();
    }

    /***** */
public function f_soc_perform_rep($frm_dt, $to_dt){
    $query  = $this->db->query("SELECT c.district_name,d.block_name,b.soc_name ,b.ph_no,b.email,sum(a.round_tot_amt) AS tot_amt
    FROM td_sale a ,mm_ferti_soc b,md_district c ,md_block d
    WHERE a.soc_id=b.soc_id
    and a.br_cd=b.district
    and b.district=c.district_code
    and b.soc_block=d.blockcode
    and a.do_dt between '$frm_dt' and '$to_dt'
    group by c.district_name,d.block_name, b.soc_name,b.ph_no,b.email
    order by sum(a.round_tot_amt) DESC");
    return $query->result();
}

    /**** */
     /***** */
public function f_soc_perform_qtyrep($frm_dt, $to_dt){
    $query  = $this->db->query("SELECT c.district_name,d.block_name,b.soc_name ,b.ph_no,b.email,sum(if(a.unit=1,a.qty,0) )AS tot_qty
    FROM td_sale a ,mm_ferti_soc b,md_district c ,md_block d
    WHERE a.soc_id=b.soc_id
    and a.br_cd=b.district
    and b.district=c.district_code
    and b.soc_block=d.blockcode
    and a.do_dt between '$frm_dt' and '$to_dt'
    group by c.district_name,d.block_name, b.soc_name,b.ph_no,b.email
    order by sum(if(a.unit=1,a.qty,0) ) DESC");
    return $query->result();
}

    
/******************************* */
public function f_soclst_ho_rep($frm_dt, $to_dt)
    {

        $query  = $this->db->query("SELECT 
        '' AS CUSTOMER_GROUP,
        'M/s' AS TITLE,
        a.soc_name AS CUSTOMER_NAME,
        a.soc_add AS ADDRESS,
        a.panc_mun AS LOCATION,
        b.district_name AS DISTRICT,
        a.pin AS PIN_CODE,
        c.block_name AS BLOCK,
        a.ph_no,
        a.email,
        a.retailmfms,
        a.mfms AS whole_sale_mfms,
        a.license_no AS Whole_sale_licen_no,
        a.license_from_dt AS Whole_sale_licen_frm_dt,
        a.license_to_dt AS Whole_sale_licen_to_dt,
        a.retail_license_no,
        a.retail_license_from_dt,
        a.reatil_license_to_dt,
        a.gstin,
        a.pan,
    
        COALESCE(sales.sl_qty, 0) AS sl_qty,
        COALESCE(sales.sale_qty, 0) AS sale_qty,
        COALESCE(sales.tot_amt, 0) AS tot_amt
    
    FROM mm_ferti_soc a
    
    INNER JOIN md_district b 
        ON a.district = b.district_code
    
    INNER JOIN md_block c 
        ON a.soc_block = c.blockcode
    
    LEFT JOIN (
        SELECT 
            soc_id,
    
            /* Raw sale quantity only for unit 1, 2 and 6 */
            SUM(
                CASE 
                    WHEN unit IN (1, 2, 6) THEN qty
                    ELSE 0
                END
            ) AS sl_qty,
    
            /* Converted quantity */
            SUM(
                CASE 
                    WHEN unit = 1 THEN qty
                    WHEN unit = 2 THEN qty / 1000
                    WHEN unit = 6 THEN qty / 10000
                    ELSE 0
                END
            ) AS sale_qty,
    
            /* Amount only for unit 1, 2 and 6 */
            SUM(
                CASE 
                    WHEN unit IN (1, 2, 6) THEN tot_amt
                    ELSE 0
                END
            ) AS tot_amt
    
        FROM td_sale
    
        WHERE do_dt BETWEEN '$frm_dt' AND '$to_dt'
         
    
        GROUP BY soc_id
    
    ) sales 
        ON sales.soc_id = a.soc_id
    
    WHERE (
        a.soc_name LIKE '%SKUS%'
        OR a.soc_name LIKE '%S.K.U.S%'
        OR a.soc_name LIKE '%S K U S%'
        OR a.soc_name LIKE '%Krishi Unnayan%'
        OR a.soc_name LIKE '%PRIMARY CO-OP%'
    )
    
    ORDER BY 
        b.district_name,
        a.soc_name");

        return $query->result();
    }
    /*************Delivery Register Comapny Wise*********************/
    public function p_delivery_reg_compwse($frm_dt, $to_dt, $br_cd, $comp_id)
    {

        /* $query  = $this->db->query("SELECT a.do_dt,a.trans_do,a.prod_id,b.prod_desc,a.sale_ro,a.qty,a.soc_id,c.soc_name,d.short_name,b.unit,b.qty_per_bag,
    (select distinct  paid_id from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and comp_id=$comp_id and soc_id=a.soc_id ) as paid_id,
    (select distinct  paid_dt from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and comp_id=$comp_id and soc_id=a.soc_id ) as paid_dt,
    (select distinct ro_dt from td_purchase where ro_no=a.sale_ro and br=$br_cd and comp_id=$comp_id) ro_dt,
    (select   sum(paid_amt) from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and comp_id=$comp_id and soc_id=a.soc_id) as paid_amt
    FROM  td_sale a,mm_product b ,mm_ferti_soc c,mm_company_dtls d
    WHERE a.prod_id=b.prod_id
    and a.soc_id=c.soc_id
    and a.comp_id=d.comp_id
    and a.br_cd=$br_cd and a.comp_id=$comp_id
    and a.do_dt between '$frm_dt' and '$to_dt'");*/
        $query  = $this->db->query("SELECT a.do_dt,a.trans_do,a.prod_id,b.prod_desc,a.sale_ro,a.qty,a.soc_id,c.soc_name,d.short_name,b.unit,b.qty_per_bag,
   (select distinct  paid_dt from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and comp_id=$comp_id and soc_id=a.soc_id limit 1) as paid_dt,
   (select distinct ro_dt from td_purchase where ro_no=a.sale_ro and br=$br_cd and comp_id=$comp_id) ro_dt,
    (select   sum(paid_amt) from tdf_payment_recv where sale_invoice_no=a.trans_do and branch_id=$br_cd and comp_id=$comp_id and soc_id=a.soc_id) as paid_amt
    FROM  td_sale a,mm_product b ,mm_ferti_soc c,mm_company_dtls d
    WHERE a.prod_id=b.prod_id
    and a.soc_id=c.soc_id
    and a.comp_id=d.comp_id
    and a.br_cd=$br_cd and a.comp_id=$comp_id
    and a.do_dt between '$frm_dt' and '$to_dt'");
        return $query->result();
    }

    /*********************************** */

    public function p_ro_wise_soc_stk($all_data)
    {

        try {
            $this->db->reconnect();

            $sql = "CALL `p_ro_wise_soc_stk`(?,?,?)";

            $data_w = $this->db->query($sql, $all_data);
            // echo $this->db->last_query();
            // die();
            //              
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $data_w->result();
    }

    /********************************** */


    public function p_ro_wise_prof_calc($fdate, $tdate, $comp, $branchId)
    {

        //     try {
        //         $this->db->reconnect();

        //         $sql = "CALL `p_ro_wise_prof_calc`(?,?,?)";

        //         $data_w = $this->db->query($sql,$all_data); 
        // // echo $this->db->last_query();
        // // die();
        // //              
        //         $this->db->close();


        //     } catch (Exception $e) {
        //         echo $e->getMessage();
        //     }

        $q = $this->db->query('SELECT c.short_name comp_name,
d.prod_desc,
a.ro_no,
a.ro_dt,
round(a.tot_amt /a.qty,3) as rate,
a.tot_amt as pur_net_amt,
a.qty qty,
sum(b.qty)as sale_qty,
d.unit,
d.qty_per_bag qty_per_bag,
b.sale_rt,
sum(b.round_tot_amt)sale_amt,
sum(b.round_tot_amt) - a.tot_amt as profit,
round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
(a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold
FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d
WHERE a.ro_no=b.sale_ro
and a.comp_id=b.comp_id
and a.prod_id=b.prod_id
and a.comp_id=c.comp_id
and a.prod_id=d.prod_id
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '
and a.br=' . $branchId . '
group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt
UNION
SELECT c.short_name comp_name,
d.prod_desc,
a.ro_no,
a.ro_dt,
round(a.tot_amt /a.qty,3)  as rate,
a.tot_amt as pur_net_amt,
a.qty qty,
0 sale_qty,
d.unit,
d.qty_per_bag qty_per_bag,
0 sale_rt,
0 sale_amt,
0 as profit,
0 pro,
0 rt_gst,
a.tot_amt as unsold
FROM td_purchase a, mm_company_dtls c,mm_product d
WHERE a.comp_id=c.COMP_ID
and a.prod_id=d.PROD_ID
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '
and a.br=' . $branchId . '
and a.ro_no not in (select sale_ro from td_sale 
             where do_dt between "' . $fdate . '" and "' . $tdate . '"
             and   comp_id = ' . $comp . ')');

        return $q->result();


        //;


    }
    /************************************************ */
    public function p_ro_wise_prof_calc_all($fdate, $tdate, $comp, $br)
    {

    
    $q = $this->db->query('SELECT c.short_name comp_name,
    d.prod_desc,
    a.ro_no,
    a.ro_dt,
    round(a.tot_amt /a.qty,3) as rate,
    a.tot_amt as pur_net_amt,
    a.qty qty,
    sum(b.qty)as sale_qty,
    d.unit,
    d.qty_per_bag qty_per_bag,
    b.sale_rt,
    sum(b.round_tot_amt)sale_amt,
    sum(b.round_tot_amt) - a.tot_amt as profit,
    round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
    round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
    (a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold
FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d
WHERE a.ro_no=b.sale_ro
and a.comp_id=b.comp_id
and a.prod_id=b.prod_id
and a.comp_id=c.comp_id
and a.prod_id=d.prod_id
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '
and a.br= ' . $br. '
group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt
UNION
SELECT c.short_name comp_name,
    d.prod_desc,
    a.ro_no,
    a.ro_dt,
    round(a.tot_amt /a.qty,3)  as rate,
    a.tot_amt as pur_net_amt,
    a.qty qty,
    0 sale_qty,
    d.unit,
    d.qty_per_bag qty_per_bag,
    0 sale_rt,
    0 sale_amt,
    0 as profit,
    0 pro,
    0 rt_gst,
    a.tot_amt as unsold
FROM td_purchase a, mm_company_dtls c,mm_product d
WHERE a.comp_id=c.COMP_ID
and a.prod_id=d.PROD_ID
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '
and a.br= ' . $br. '
and a.ro_no not in (select sale_ro from td_sale 
                 where do_dt between "' . $fdate . '" and "' . $tdate . '"
                 and br_cd= ' . $br. '
                 and   comp_id = ' . $comp . ')');

        return $q->result();
    }
///////////////////////////////
public function p_ro_wise_prof_calc_allbr($fdate, $tdate, $comp)
    {

    
    $q = $this->db->query('SELECT c.short_name comp_name,
    d.prod_desc,
    a.ro_no,
    a.ro_dt,
    round(a.tot_amt /a.qty,3) as rate,
    a.tot_amt as pur_net_amt,
    a.qty qty,
    sum(b.qty)as sale_qty,
    d.unit,
    d.qty_per_bag qty_per_bag,
    b.sale_rt,
    sum(b.round_tot_amt)sale_amt,
    sum(b.round_tot_amt) - a.tot_amt as profit,
    round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
    round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
    (a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold
FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d
WHERE a.ro_no=b.sale_ro
and a.comp_id=b.comp_id
and a.prod_id=b.prod_id
and a.comp_id=c.comp_id
and a.prod_id=d.prod_id
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '

group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt
UNION
SELECT c.short_name comp_name,
    d.prod_desc,
    a.ro_no,
    a.ro_dt,
    round(a.tot_amt /a.qty,3)  as rate,
    a.tot_amt as pur_net_amt,
    a.qty qty,
    0 sale_qty,
    d.unit,
    d.qty_per_bag qty_per_bag,
    0 sale_rt,
    0 sale_amt,
    0 as profit,
    0 pro,
    0 rt_gst,
    a.tot_amt as unsold
FROM td_purchase a, mm_company_dtls c,mm_product d
WHERE a.comp_id=c.COMP_ID
and a.prod_id=d.PROD_ID
and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
and a.comp_id = ' . $comp . '

and a.ro_no not in (select sale_ro from td_sale 
                 where do_dt between "' . $fdate . '" and "' . $tdate . '"
                 
                 and   comp_id = ' . $comp . ')');

        return $q->result();
    }


/////////
    public function p_ro_wise_prof_calc_all_comp_pro_dist($fdate, $tdate, $comp, $product_id, $district_id)
    {
        if($district_id != 0 ){
            $q = $this->db->query('SELECT c.short_name comp_name,
            d.prod_desc,
            a.ro_no,
            a.ro_dt,
            round(a.tot_amt /a.qty,3) as rate,
            a.tot_amt as pur_net_amt,
            a.qty qty,
            sum(b.qty)as sale_qty,
            d.unit,
            d.qty_per_bag qty_per_bag,
            b.sale_rt,
            sum(b.round_tot_amt)sale_amt,
            sum(b.round_tot_amt) - a.tot_amt as profit,
            round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
            round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
            (a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold,e.branch_name
        FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d,md_branch e
        WHERE a.ro_no=b.sale_ro
        and a.comp_id=b.comp_id
        and a.prod_id=b.prod_id
        and a.comp_id=c.comp_id
        and a.prod_id=d.prod_id

        and a.br=b.br_cd
        and b.br_cd=e.id

        and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
        and a.comp_id = ' . $comp . '
        and a.prod_id = ' . $product_id . '
        and a.br = ' . $district_id . '
        group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt,e.branch_name
        UNION
        SELECT c.short_name comp_name,
            d.prod_desc,
            a.ro_no,
            a.ro_dt,
            round(a.tot_amt /a.qty,3)  as rate,
            a.tot_amt as pur_net_amt,
            a.qty qty,
            0 sale_qty,
            d.unit,
            d.qty_per_bag qty_per_bag,
            0 sale_rt,
            0 sale_amt,
            0 as profit,
            0 pro,
            0 rt_gst,
            a.tot_amt as unsold,e.branch_name
        FROM td_purchase a, mm_company_dtls c,mm_product d,md_branch e
        WHERE a.comp_id=c.COMP_ID
        and a.prod_id=d.PROD_ID
        and a.br=e.id
        and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
        and a.comp_id = ' . $comp . '
        and a.prod_id = ' . $product_id . '
        and a.br = ' . $district_id . '
        and a.ro_no not in (select sale_ro from td_sale 
                         where do_dt between "' . $fdate . '" and "' . $tdate . '"
                         and   comp_id = ' . $comp . ')');
        }else if($district_id == 0 && $product_id == 0){
            $q = $this->db->query('SELECT c.short_name comp_name,
        d.prod_desc,
        a.ro_no,
        a.ro_dt,
        round(a.tot_amt /a.qty,3) as rate,
        a.tot_amt as pur_net_amt,
        a.qty qty,
        sum(b.qty)as sale_qty,
        d.unit,
        d.qty_per_bag qty_per_bag,
        b.sale_rt,
        sum(b.round_tot_amt)sale_amt,
        sum(b.round_tot_amt) - a.tot_amt as profit,
        round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
        round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
        (a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold,e.branch_name
    FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d,md_branch e
    WHERE a.ro_no=b.sale_ro
    and a.comp_id=b.comp_id
    and a.prod_id=b.prod_id
    and a.comp_id=c.comp_id
    and a.prod_id=d.prod_id
    and a.br=b.br_cd
    and b.br_cd=e.id
    and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
    and a.comp_id = ' . $comp . '
    
    group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt,e.branch_name
    UNION
    SELECT c.short_name comp_name,
        d.prod_desc,
        a.ro_no,
        a.ro_dt,
        round(a.tot_amt /a.qty,3)  as rate,
        a.tot_amt as pur_net_amt,
        a.qty qty,
        0 sale_qty,
        d.unit,
        d.qty_per_bag qty_per_bag,
        0 sale_rt,
        0 sale_amt,
        0 as profit,
        0 pro,
        0 rt_gst,
        a.tot_amt as unsold,e.branch_name
    FROM td_purchase a, mm_company_dtls c,mm_product d,md_branch e
    WHERE a.comp_id=c.COMP_ID
    and a.prod_id=d.PROD_ID
    and a.br=e.id
    and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
    and a.comp_id = ' . $comp . '
      and a.ro_no not in (select sale_ro from td_sale 
                     where do_dt between "' . $fdate . '" and "' . $tdate . '"
                     and   comp_id = ' . $comp . ')');

    }else{
            $q = $this->db->query('SELECT c.short_name comp_name,
        d.prod_desc,
        a.ro_no,
        a.ro_dt,
        round(a.tot_amt /a.qty,3) as rate,
        a.tot_amt as pur_net_amt,
        a.qty qty,
        sum(b.qty)as sale_qty,
        d.unit,
        d.qty_per_bag qty_per_bag,
        b.sale_rt,
        sum(b.round_tot_amt)sale_amt,
        sum(b.round_tot_amt) - a.tot_amt as profit,
        round((round(sum(b.round_tot_amt)/sum(b.qty),2)- round(a.tot_amt /a.qty,3))*sum(b.qty),2) pro,
        round(sum(b.round_tot_amt)/sum(b.qty),2)rt_gst,
        (a.qty- sum(b.qty))*round(a.tot_amt /a.qty,3) as unsold,e.branch_name
    FROM td_purchase a ,td_sale b,mm_company_dtls c,mm_product d,md_branch e
    WHERE a.ro_no=b.sale_ro
    and a.comp_id=b.comp_id
    and a.prod_id=b.prod_id
    and a.comp_id=c.comp_id
    and a.prod_id=d.prod_id
    and a.br=b.br_cd
    and b.br_cd=e.id
    and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
    and a.comp_id = ' . $comp . '
    and a.prod_id = ' . $product_id . '
    group by c.comp_name,d.prod_desc,a.ro_no,a.ro_dt,round(a.tot_amt /a.qty,3),a.tot_amt,a.qty,d.unit,d.qty_per_bag,b.sale_rt,e.branch_name
    UNION
    SELECT c.short_name comp_name,
        d.prod_desc,
        a.ro_no,
        a.ro_dt,
        round(a.tot_amt /a.qty,3)  as rate,
        a.tot_amt as pur_net_amt,
        a.qty qty,
        0 sale_qty,
        d.unit,
        d.qty_per_bag qty_per_bag,
        0 sale_rt,
        0 sale_amt,
        0 as profit,
        0 pro,
        0 rt_gst,
        a.tot_amt as unsold,e.branch_name
    FROM td_purchase a, mm_company_dtls c,mm_product d,md_branch e
    WHERE a.comp_id=c.COMP_ID
    and a.prod_id=d.PROD_ID
    and a.br=e.id
    and a.ro_dt between "' . $fdate . '" and "' . $tdate . '"
    and a.comp_id = ' . $comp . '
    and a.prod_id = ' . $product_id . '
    and a.ro_no not in (select sale_ro from td_sale 
                     where do_dt between "' . $fdate . '" and "' . $tdate . '"
                     and   comp_id = ' . $comp . ')');
        }
        

        return $q->result();
    }



    /************************************************ */
    public function p_sale_purchase($all_data)
    {

        try {
            $this->db->reconnect();

            $sql = "CALL `p_sale_purchase`(?,?,?,?)";

            $data_w = $this->db->query($sql, $all_data);
            // echo $this->db->last_query();
            // die();        
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $data_w->result();
    }




    public function p_soc_wse_sale_purchase($all_data)
    {

        try {
            $this->db->reconnect();

            $sql = "CALL `p_soc_wse_sale_purchase`(?,?,?,?,?,?)";

            $data_x = $this->db->query($sql, $all_data);
            // echo $this->db->last_query();
            // die();
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $data_x->result();
    }

    public function p_ro_wise_soc_ro($from_dt, $to_dt, $branch)
    {
        $sql = "select a.ro_no,a.ro_dt,b.comp_name,c.prod_desc ,c.unit,sum(c.qty_per_bag)qty_per_bag,sum(a.net_amt)tot_net ,sum(a.qty)tot_qty
            from td_purchase a,mm_company_dtls b,mm_product c,mm_unit d
            where a.comp_id=b.comp_id
            and a.prod_id=c.prod_id
            and c.unit=d.id
            and a.trans_dt >= '$from_dt' AND a.trans_dt <= '$to_dt' AND a.br ='$branch'
            group by a.ro_no,a.ro_dt,b.comp_name,c.prod_desc order by a.ro_no,c.unit";
        $query = $this->db->query($sql);
        return $query->result();
    }

   

    public function s_ro_wise_soc_ro($from_dt, $to_dt, $branch)
    {
        $sql = "select a.sale_ro,b.soc_name,sum(a.qty)tot_qty,ifnull(sum(a.round_tot_amt),0)tot_amt 
            from td_sale a,mm_ferti_soc b
            where a.soc_id=b.soc_id
            and a.do_dt >= '$from_dt' AND a.do_dt <= '$to_dt' AND a.br_cd ='$branch'  group by a.sale_ro,b.soc_name ";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function f_get_soc_ledger($frmDt, $toDt, $branch, $soc_id)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        $sql = "select  trans_dt,prod,inv_no, soc_id,soc_name,sum(paid_amt) as tot_paid,sum(paybl) as tot_payble,sum(cgst)cgst,sum(sgst)sgst,ro_no,ro_dt,sum(qty) qty ,sum(tot_recv) tot_recv,remarks
        from( 
          SELECT c.op_dt as trans_dt,'' prod,'' as inv_no, c.soc_id soc_id,b.soc_name,if(sum(c.balance)<0,
          sum(c.balance),0) as paid_amt,
          0 paybl,0 cgst,0 sgst,''ro_no,'' as ro_dt,0 as qty,
            if(sum(c.balance)>0,sum(c.balance),0) tot_recv ,'Opening' remarks
            FROM td_soc_opening c,mm_ferti_soc b 
            where c.soc_id=b.soc_id 
            and c.soc_id = '$soc_id'
            and c.br_cd='$branch' 
            and c.op_dt='$frmDt'
            union
            SELECT paid_dt,'' prod,c.paid_id  as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,0 paybl,0 cgst,0 sgst,''ro_no,d.ro_dt as ro_dt,0 as qty,
            sum(c.paid_amt) tot_recv ,'Cheque Adj' remarks
            FROM tdf_payment_recv c,mm_ferti_soc b,td_purchase d where c.soc_id=b.soc_id and c.soc_id = '$soc_id'
            and c.branch_id='$branch' and c.ro_no = d.ro_no
            and c.pay_type=3 
            and c.paid_dt between '$frmDt' and '$toDt' group by soc_name,c.soc_id,c.paid_id,d.ro_dt,paid_dt
            union
             SELECT paid_dt,'' prod,c.paid_id  as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,0 paybl,0,0,'' ro_no,d.ro_dt as ro_dt,0 as qty ,sum(c.paid_amt) tot_recv ,
              'Draft Adj' remarks
             FROM tdf_payment_recv c,mm_ferti_soc b,td_purchase d where c.soc_id=b.soc_id and c.soc_id = '$soc_id'and c.branch_id='$branch' and c.ro_no = d.ro_no 
             and c.pay_type=4 
             and c.paid_dt between '$frmDt' and '$toDt' group by soc_name,c.soc_id,c.paid_id,d.ro_dt,paid_dt
             union
             SELECT paid_dt,'' prod,c.paid_id  as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,0 paybl,0,0,'' as ro_no,d.ro_dt as ro_dt,0 as qty,sum(c.paid_amt) tot_recv ,'Pay Order Adj' remarks
             FROM tdf_payment_recv c,mm_ferti_soc b,td_purchase d where c.soc_id=b.soc_id and c.soc_id = '$soc_id'and c.branch_id='$branch' and c.ro_no = d.ro_no 
             and c.pay_type=5 and c.paid_dt between '$frmDt' and '$toDt' group by soc_name,c.soc_id,c.paid_id,d.ro_dt,paid_dt
             union
             SELECT paid_dt,'' prod,c.paid_id as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,0 paybl,0,0,'' ro_no,d.ro_dt as ro_dt,0 as qty ,sum(c.paid_amt) tot_recv ,'NEFT Adj' remarks
             FROM tdf_payment_recv c,mm_ferti_soc b,td_purchase d where c.soc_id=b.soc_id and c.soc_id = '$soc_id'and c.branch_id='$branch' and c.ro_no = d.ro_no 
             and c.pay_type=7 and c.paid_dt between '$frmDt' and '$toDt' group by soc_name,c.soc_id,c.paid_id,d.ro_dt,paid_dt
             union
             SELECT c.trans_dt  paid_dt,'' prod,c.recpt_no as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,sum(c.tot_amt) paybl,0,0,c.ro ro_no,d.ro_dt as ro_dt,0 as qty ,0 tot_recv ,'DR Note' remarks
             FROM drnote_br c,mm_ferti_soc b,td_purchase d 
             where c.soc_id=b.soc_id  and c.soc_id = '$soc_id'  and c.branch_id='$branch' 
             and c.ro= d.ro_no   and c.trans_dt between '$frmDt' and '$toDt' 
  group by soc_name,c.soc_id,c.recpt_no,d.ro_dt,c.trans_dt
  union
            
         SELECT trans_dt,'' prod,recpt_no as inv_no, c.soc_id soc_id,soc_name,sum(c.tot_amt) as paid_amt,0 paybl,0,0,c.ro as ro_no,trans_dt as ro_dt,0 as qty ,0,'Cr note' remarks
            FROM tdf_dr_cr_note c,mm_ferti_soc b,td_sale d where c.soc_id=b.soc_id and c.soc_id = '$soc_id'and c.branch_id='$branch' and c.invoice_no = d.trans_do and c.trans_flag='R' and c.trans_dt between '$frmDt' and '$toDt' and c.catg!=7
            group by trans_dt, recpt_no,c.soc_id ,soc_id,soc_name,c.ro
            union
            SELECT trans_dt,'' prod,recpt_no as inv_no, c.soc_id soc_id,soc_name,sum(c.tot_amt) as paid_amt,0 paybl,0,0,c.ro as ro_no,trans_dt as ro_dt,0 as qty ,0,'Cr note' remarks
            FROM tdf_dr_cr_note c,mm_ferti_soc b 
            where c.soc_id=b.soc_id 
            and c.soc_id = '$soc_id'
            and c.branch_id='$branch'
            and c.ref_invoice_no='0'
             and c.trans_flag='R' and c.trans_dt between '$frmDt' and '$toDt' 
            group by trans_dt, recpt_no,c.soc_id ,soc_id,soc_name,c.ro
            union
         SELECT trans_dt,'' prod,receipt_no as inv_no, c.soc_id soc_id,soc_name,c.adv_amt as paid_amt,0 paybl,0,0,''as ro_no,trans_dt as ro_dt,0 as qty ,0,'Advance' remarks
            FROM tdf_advance c,mm_ferti_soc b where c.soc_id=b.soc_id 
            and c.soc_id = '$soc_id'
            and c.branch_id='$branch'
            and c.fin_yr='$fin_id'
            and c.trans_type='I' 
            and c.trans_dt between '$frmDt' and '$toDt'
            union
            SELECT trans_dt,'' prod,receipt_no as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,c.adv_amt tot_payble,0,0,''as ro_no,trans_dt as ro_dt,0 as qty ,0,'TRF TO INSECT' remarks
            FROM tdf_advance c,mm_ferti_soc b where c.soc_id=b.soc_id 
            and c.soc_id = '$soc_id'
            and c.branch_id='$branch'
            and c.fin_yr='$fin_id'
            and c.trans_type='O' 
            and transfer_flag='Y'
            and c.trans_dt between '$frmDt' and '$toDt'
         union
         SELECT c.do_dt,e.prod_desc prod,c.trans_do as inv_no, c.soc_id,b.soc_name,0 tot_paid ,c.taxable_amt as tot_payble,c.cgst ,c.sgst,c.sale_ro,d.ro_dt,c.qty ,0,'Sale' remarks
            FROM mm_ferti_soc b ,td_sale c,td_purchase d ,mm_product e
            where c.br_cd=b.district and c.br_cd='$branch' 
            and c.soc_id=b.soc_id and b.soc_id = '$soc_id'
            and c.sale_ro = d.ro_no and c.do_dt between '$frmDt' and '$toDt' 
            and c.prod_id=e.prod_id
            Union
            SELECT trans_dt,'' prod,recpt_no as inv_no, c.soc_id soc_id,soc_name,sum(a.tot_amt) as paid_amt,0 paybl,0,0,ro as ro_no,trans_dt as ro_dt,0 as qty ,0,'Cr note' remarks
     FROM tdf_dr_cr_note a ,mm_ferti_soc  c
     WHERE a.branch_id = $branch and a.remarks like '%MIGATED%' and recpt_no like '%YRLY%' 
     and a.soc_id=c.soc_id
     and a.soc_id = '$soc_id'
     and trans_dt between '$frmDt' and '$toDt'
            Union
            SELECT MAX(trans_dt),'' prod,'' as inv_no, c.soc_id soc_id,soc_name,0 as paid_amt,sum(c.tot_amt),0,0,''as ro_no,trans_dt as ro_dt,0 as qty ,0,'TCS' remarks
         FROM drnote_tcs c,mm_ferti_soc b
         where c.soc_id=b.soc_id
         and c.soc_id = '$soc_id'
         and c.branch_id ='$branch'
         and c.trans_dt between '$frmDt' and '$toDt'
         and c.trans_dt and c.tot_amt>0
           )a
            group by soc_id,soc_name,ro_no,ro_dt,inv_no 
            ORDER BY a.trans_dt,a.inv_no";
        $query  = $this->db->query($sql);
        //ORDER BY `a`.`trans_dt`");
        return $query->result();
    }

    public function f_get_allsoc_pay($frmDt, $toDt, $comp_id)
    {

        $query  = $this->db->query("select e.short_name,a.ro_no,c.district_name,a.paid_dt,b.soc_name,
								sum(a.paid_amt)tot_paid,sum(a.net_recvble_amt)tot_payble
								from tdf_payment_recv a,mm_ferti_soc b,md_district c,mm_company_dtls e
								where a.soc_id=b.soc_id
								and b.district=c.district_code
								and a.comp_id=$comp_id
								and a.comp_id=e.comp_id
								and a.paid_dt between '$frmDt' and '$toDt'
								and a.approval_status='A'
								and a.net_recvble_amt>0
								group by c.district_name,a.paid_dt,b.soc_name,a.ro_no
								order by c.district_name,a.paid_dt");
        return $query->result();
    }

    public function f_get_stockpoint($ro)
    {

        $query  = $this->db->query("select   b.soc_name as soc_name,a.ro_no,d.unit_name,c.unit,c.QTY_PER_BAG
                                        from  td_purchase a ,mm_ferti_soc b,mm_product c,mm_unit d
                                        where  a.stock_point=b.soc_id 
                                        and a.prod_id=c.prod_id
                                        and c.unit=d.id
                                        and  a.ro_no='$ro'");
        return $query->row();
    }

    public function f_get_soc_paid($frmDt, $toDt, $branch)
    {
        $query  = $this->db->query("
                                        SELECT a.soc_id,b.soc_name,sum(a.paid_amt)tot_paid 
                                        FROM `tdf_payment_recv`a ,mm_ferti_soc b 
                                        where a.branch_id=b.district 
                                        and a.branch_id=$branch
                                        and a.soc_id=b.soc_id 
                                        and a.paid_dt between '$frmDt' and '$toDt'
                                        group by b.soc_name,a.soc_id ");

        return $query->result();
    }



    public function f_get_allsoc_paid($frmDt, $toDt)
    {
        $query  = $this->db->query("
                                        SELECT a.soc_id,b.soc_name,sum(a.paid_amt)tot_paid 
                                        FROM `tdf_payment_recv`a ,mm_ferti_soc b 
                                        where a.branch_id=b.district 
                                       
                                        and a.soc_id=b.soc_id 
                                        and a.paid_dt between '$frmDt' and '$toDt'
                                        group by b.soc_name,a.soc_id ");

        return $query->result();
    }

    public function f_get_sales_society($branch, $frmDt, $toDt, $soc_id)
    {
        $query  = $this->db->query("select a.trans_do,a.do_dt,a.trans_type,a.sale_ro,a.qty,a.soc_id,d.soc_name,
                                               a.sale_rt,a.taxable_amt taxable_amt,a.cgst,a.sgst,a.dis,a.tot_amt,c.short_name,b.PROD_DESC

                                        from td_sale a,mm_product b,mm_company_dtls c,mm_ferti_soc d
                                        where  a.prod_id = b.PROD_ID
                                        and    a.comp_id = c.COMP_ID
                                        and    a.stock_point  = '$soc_id'
                                        and    a.br_cd   = '$branch'
                                        and    a.stock_point  = d.soc_id
                                        and    a.do_dt between '$frmDt' and '$toDt'
                                        ");

        return $query->result();
    }

    public function get_fersociety_name($soc_id)
    {

        $sql = "select soc_name
			     from mm_ferti_soc where soc_id = '$soc_id' order by  soc_name";

        $result = $this->db->query($sql);

        return $result->row();
    }
    public function get_comp_name($comp_id)
    {

        $sql = "select comp_name
         from mm_company_dtls where comp_id = '$comp_id' order by  comp_name";

        $result = $this->db->query($sql);

        return $result->row();
    }
    public function f_get_sales_branch($frmDt, $toDt, $br,$comp_id)
    {
        if($br > 0){
            $branch = 'and a.br_cd = '.$br;
        }else{
            $branch = ''; 
        }
        if($comp_id > 0){
            $company = 'and a.comp_id = '.$comp_id;
        }else{
            $company = ''; 
        }

        // $query  = $this->db->query("select a.trans_do,a.do_dt,a.trans_type,a.sale_ro,a.qty,a.soc_id,d.soc_name,b.unit,b.qty_per_bag,
        //                                 a.sale_rt,a.taxable_amt,a.cgst,a.sgst,a.dis,a.tot_amt,c.short_name,b.PROD_DESC
        //                                 from td_sale a,mm_product b,mm_company_dtls c,mm_ferti_soc d
        //                                 where  a.prod_id = b.PROD_ID
        //                                 and    a.comp_id = c.COMP_ID
        //                                 and a.soc_id=d.soc_id
        //                                 $branch  $company 
        //                                 and    a.do_dt between '$frmDt' and '$toDt'
        //                                 order by a.do_dt");


        // $query  = $this->db->query("select a.trans_do,a.do_dt,a.trans_type,a.sale_ro,a.qty,a.soc_id,d.soc_name,b.unit,b.qty_per_bag, a.sale_rt,a.taxable_amt,a.cgst,a.sgst,a.dis,a.tot_amt,c.short_name,b.PROD_DESC, 
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=1 and remarks!='CRN' ))cash_dis,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=2 and remarks!='CRN' ))dis,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=3 and remarks!='CRN'))trans_sub,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=4 and remarks!='CRN'))spl_rbt,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=5 and remarks!='CRN'))prce_prot,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=6 and remarks!='CRN'))qty_rbt,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=8 and remarks!='CRN'))rail_dis,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=9 and remarks!='CRN'))matrix,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=10 and remarks!='CRN'))gst_tds,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=11 and remarks!='CRN'))trans_hanl,
        // sum((select sum(x.tot_amt) from tdf_dr_cr_note x where a.trans_do=x.invoice_no and a.comp_id=x.comp_id and a.soc_id=x.soc_id and catg=12 and remarks!='CRN'))rbt_sbs
        // from td_sale a,mm_product b,mm_company_dtls c,mm_ferti_soc d 
        // where a.prod_id = b.PROD_ID and a.comp_id = c.COMP_ID and a.soc_id=d.soc_id 
        // $branch  $company
        // and a.do_dt between '$frmDt' and '$toDt' 
        // group by a.trans_do,a.do_dt,a.trans_type,a.sale_ro,a.qty,a.soc_id,d.soc_name,b.unit,b.qty_per_bag, a.sale_rt,a.taxable_amt,a.cgst,a.sgst,a.dis,a.tot_amt,c.short_name,b.PROD_DESC") ;                               
/////////////////////////////////
  $query  = $this->db->query("SELECT 
    a.trans_do, 
    a.do_dt, 
    a.trans_type, 
    a.sale_ro, 
    a.qty, 
    a.soc_id, 
    d.soc_name,
    b.unit, 
    b.qty_per_bag, 
    a.sale_rt, 
    a.taxable_amt, 
    a.cgst, 
    a.sgst, 
    a.dis, 
    a.tot_amt, 
    c.short_name, 
    b.PROD_DESC,
    e.district_name,
    COALESCE(x.cash_dis, 0)      AS cash_dis,
    COALESCE(x.dis, 0)           AS dis,
    COALESCE(x.trans_sub, 0)     AS trans_sub,
    COALESCE(x.spl_rbt, 0)       AS spl_rbt,
    COALESCE(x.prce_prot, 0)     AS prce_prot,
    COALESCE(x.qty_rbt, 0)       AS qty_rbt,
    COALESCE(x.rail_dis, 0)      AS rail_dis,
    COALESCE(x.matrix, 0)        AS matrix,
    COALESCE(x.gst_tds, 0)       AS gst_tds,
    COALESCE(x.trans_hanl, 0)    AS trans_hanl,
    COALESCE(x.rbt_sbs, 0)       AS rbt_sbs

FROM td_sale a
JOIN mm_product b ON a.prod_id = b.PROD_ID
JOIN mm_company_dtls c ON a.comp_id = c.COMP_ID
JOIN mm_ferti_soc d ON a.soc_id = d.soc_id
JOIN md_district e ON a.br_cd=e.district_code
LEFT JOIN (
    SELECT invoice_no,
        SUM(CASE WHEN catg = 1  THEN tot_amt ELSE 0 END) AS cash_dis,
        SUM(CASE WHEN catg = 2  THEN tot_amt ELSE 0 END) AS dis,
        SUM(CASE WHEN catg = 3  THEN tot_amt ELSE 0 END) AS trans_sub,
        SUM(CASE WHEN catg = 4  THEN tot_amt ELSE 0 END) AS spl_rbt,
        SUM(CASE WHEN catg = 5  THEN tot_amt ELSE 0 END) AS prce_prot,
        SUM(CASE WHEN catg = 6  THEN tot_amt ELSE 0 END) AS qty_rbt,
        SUM(CASE WHEN catg = 8  THEN tot_amt ELSE 0 END) AS rail_dis,
        SUM(CASE WHEN catg = 9  THEN tot_amt ELSE 0 END) AS matrix,
        SUM(CASE WHEN catg = 10 THEN tot_amt ELSE 0 END) AS gst_tds,
        SUM(CASE WHEN catg = 11 THEN tot_amt ELSE 0 END) AS trans_hanl,
        SUM(CASE WHEN catg = 12 THEN tot_amt ELSE 0 END) AS rbt_sbs
    FROM tdf_dr_cr_note
    WHERE remarks != 'CRN'
    GROUP BY invoice_no
) x ON a.trans_do = x.invoice_no

WHERE a.do_dt between '$frmDt' and '$toDt'
$branch  $company
GROUP BY 
    a.trans_do, a.do_dt, a.trans_type, a.sale_ro, a.qty, a.soc_id, d.soc_name,
    b.unit, b.qty_per_bag, a.sale_rt, a.taxable_amt, a.cgst, a.sgst,
    a.dis, a.tot_amt, c.short_name, b.PROD_DESC,e.district_name,
    x.cash_dis, x.dis, x.trans_sub, x.spl_rbt, x.prce_prot, x.qty_rbt,
    x.rail_dis, x.matrix, x.gst_tds, x.trans_hanl, x.rbt_sbs
    order by e.district_name,d.soc_name");
        return $query->result();
    }

    public function f_get_stock_stockwise($branch, $toDt)
    {

        $data = $this->db->query("select a.prod_id,a.stock_point,sum(a.qty) as qty,a.soc_name,b.COMP_NAME,c.unit
                                       from(select a.prod_id as prod_id,a.comp_id as comp_id,a.stock_point as stock_point,ifnull(sum(a.qty),0) as qty, b.soc_name as soc_name 
                                           from td_purchase a,mm_ferti_soc b where a.stock_point = b.soc_id and a.trans_dt <='$toDt' and a.br = '$branch' 
                                           group by a.stock_point,b.soc_name,a.prod_id,a.comp_id 
                                           UNION 
                                           select a.prod_id as prod_id,a.comp_id as comp_id,a.stock_point as stock_point,ifnull(sum(a.qty),0)*-1 as qty , b.soc_name as soc_name 
                                           from td_sale a,mm_ferti_soc b 
                                           where a.stock_point = b.soc_id 
                                           and a.br_cd = '$branch' and a.do_dt<='$toDt' 
                                           group by a.stock_point,b.soc_name,a.prod_id,a.comp_id)a,mm_company_dtls b,mm_product c
                                           where a.comp_id = b.COMP_ID
                                           and a.prod_id=c.prod_id
                                           and a.qty>0
                                           group by a.prod_id,a.stock_point,a.soc_name,b.COMP_NAME
                                           order by a.soc_name");

        if ($data->num_rows() > 0) {
            $row = $data->result();
        } else {
            $row = 0;
        }
        return $row;
    }


    public function totalAdvVoucher($comp_id, $frm_date, $to_date, $memoNumber)
    {
        if ($memoNumber == null) {

            $q = $this->db->query("SELECT SUM( adv_amt)adv_amt ,SUM(tds)tds ,SUM(net_amt)net_amt FROM 
            (select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
                        where c.branch_id = b.id
                        and   a.adv_dtl_id = c.receipt_no
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and a.fin_yr=c.fin_yr
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   c.comp_pay_flag = 'Y'
                        
                        UNION
                  select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
                 
                                    from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
                                    where c.branch_id = b.id
                                    and   a.adv_receive_no = c.detail_receipt_no
                                    and   c.prod_id = d.PROD_ID
                                    and a.fin_yr=c.fin_yr
                                    and   a.adv_dtl_id = e.fwd_receipt_no
                                    and   c.detail_receipt_no = e.detail_receipt_no
                                    and   a.trans_dt between '$frm_date' and '$to_date'
                                    and   a.comp_id = '$comp_id'
                                    and   e.comp_pay_flag = 'Y')A");
        } else {
        //     $q = $this->db->query("SELECT SUM( adv_amt)adv_amt ,SUM(tds)tds ,SUM(net_amt)net_amt FROM 
        // (select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
        //             from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
        //             where c.branch_id = b.id
        //             and   a.memo_no='$memoNumber'
        //             and   a.adv_dtl_id = c.receipt_no
        //             and a.fin_yr=c.fin_yr
        //             and   a.adv_receive_no = c.detail_receipt_no
        //             and   c.prod_id = d.PROD_ID
        //             and   a.trans_dt between '$frm_date' and '$to_date'
        //             and   a.comp_id = '$comp_id'
        //             and   c.comp_pay_flag = 'Y'
                    
        //             UNION
        //       select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
             
        //                         from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
        //                         where c.branch_id = b.id
        //                         and   a.memo_no='$memoNumber'
        //                         and   a.adv_receive_no = c.detail_receipt_no
        //                         and   c.prod_id = d.PROD_ID
        //                         and a.fin_yr=c.fin_yr
        //                         and   a.adv_dtl_id = e.fwd_receipt_no
        //                         and   c.detail_receipt_no = e.detail_receipt_no
        //                         and   a.trans_dt between '$frm_date' and '$to_date'
        //                         and   a.comp_id = '$comp_id'
        //                         and   e.comp_pay_flag = 'Y')A");
        $q = $this->db->query("SELECT SUM( adv_amt)adv_amt ,SUM(tds)tds ,SUM(net_amt)net_amt FROM 
        (select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
                    from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
                    where c.branch_id = b.id
                    and   a.memo_no='$memoNumber'
                    and   a.adv_dtl_id = c.receipt_no
                    
                    and   a.adv_receive_no = c.detail_receipt_no
                    and   c.prod_id = d.PROD_ID
                    and   a.trans_dt between '$frm_date' and '$to_date'
                    and   a.comp_id = '$comp_id'
                    and   c.comp_pay_flag = 'Y'
                    
                    UNION
              select IfNULL(sum(a.adv_amt),0)adv_amt,IfNULL((sum(a.adv_amt)*.001),0) as tds,IfNULL(sum(a.adv_amt)-(sum(a.adv_amt)*.001),0) as net_amt
             
                                from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
                                where c.branch_id = b.id
                                and   a.memo_no='$memoNumber'
                                and   a.adv_receive_no = c.detail_receipt_no
                                and   c.prod_id = d.PROD_ID
                                
                                and   a.adv_dtl_id = e.fwd_receipt_no
                                and   c.detail_receipt_no = e.detail_receipt_no
                                and   a.trans_dt between '$frm_date' and '$to_date'
                                and   a.comp_id = '$comp_id'
                                and   e.comp_pay_flag = 'Y')A");
        }

        return $q->row();
    }



    public function getallAdvData($comp_id, $frm_date, $to_date, $memoNumber)
    {

        if ($memoNumber == null) {


            $sql = "select e.COMP_NAME as comp_name,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            e.bank_name as cbank,e.bnk_branch_name as cbnk_branch_name,e.ac_no as cac_no,
            e.ifsc as cifsc
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls e
            where c.branch_id = b.id
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            and   a.comp_id = e.comp_id
            and a.fin_yr=c.fin_yr
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   c.comp_pay_flag = 'Y'
            
            UNION
            select f.COMP_NAME,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name ,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            f.bank_name as cbank,f.bnk_branch_name as cbnk_branch_name,f.ac_no as cac_no,
            f.ifsc as cifsc
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                        where c.branch_id = b.id
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and   c.comp_id = f.comp_id
                        and a.fin_yr=c.fin_yr
                        and   a.adv_dtl_id = e.fwd_receipt_no
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   e.comp_pay_flag = 'Y'
                        ";
        } else {


            // $sql = "select e.COMP_NAME as comp_name,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            // (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
			// (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            // (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            // (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            // e.bank_name as cbank,e.bnk_branch_name as cbnk_branch_name,e.ac_no as cac_no,
            // e.ifsc as cifsc
            // from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls e
            // where c.branch_id = b.id
            // and   a.memo_no='$memoNumber'
            // and   a.adv_dtl_id = c.receipt_no
            // and   a.adv_receive_no = c.detail_receipt_no
            // and   c.prod_id = d.PROD_ID
            // and   a.comp_id = e.comp_id
            // and a.fin_yr=c.fin_yr
            // and   a.trans_dt between '$frm_date' and '$to_date'
            // and   a.comp_id = '$comp_id'
            // and   c.comp_pay_flag = 'Y'
            
            // UNION
            // select f.COMP_NAME,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            // (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name ,
			// (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            // (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            // (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            // f.bank_name as cbank,f.bnk_branch_name as cbnk_branch_name,f.ac_no as cac_no,
            // f.ifsc as cifsc
            //             from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
            //             where c.branch_id = b.id
            //             and   a.memo_no='$memoNumber'
            //             and   a.adv_receive_no = c.detail_receipt_no
            //             and   c.prod_id = d.PROD_ID
            //             and   c.comp_id = f.comp_id
            //             and a.fin_yr=c.fin_yr
            //             and   a.adv_dtl_id = e.fwd_receipt_no
            //             and   c.detail_receipt_no = e.detail_receipt_no
            //             and   a.trans_dt between '$frm_date' and '$to_date'
            //             and   a.comp_id = '$comp_id'
            //             and   e.comp_pay_flag = 'Y'
            //             ";
            $sql = "select e.COMP_NAME as comp_name,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            e.bank_name as cbank,e.bnk_branch_name as cbnk_branch_name,e.ac_no as cac_no,
            e.ifsc as cifsc
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls e
            where c.branch_id = b.id
            and   a.memo_no='$memoNumber'
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            and   a.comp_id = e.comp_id
           
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   c.comp_pay_flag = 'Y'
            
            UNION
            select f.COMP_NAME,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,c.rate,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name ,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            f.bank_name as cbank,f.bnk_branch_name as cbnk_branch_name,f.ac_no as cac_no,
            f.ifsc as cifsc
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                        where c.branch_id = b.id
                        and   a.memo_no='$memoNumber'
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and   c.comp_id = f.comp_id
                        
                        and   a.adv_dtl_id = e.fwd_receipt_no
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   e.comp_pay_flag = 'Y'
                        ";
        }
        $q = $this->db->query($sql);
        return $q->result();
    }


    public function getcompfwdData($frm_date, $to_date, $branch_id)
{
    if (!empty($branch_id) && $branch_id > 0) {

        // Selected branch
        $sql = "
        SELECT 
            f.trans_dt,
            b.district_name,
            f.ro_no,p.ro_dt,
            f.fwd_no,
            f.fwd_qty,
            f.fwd_status,
            f.fin_yr,

            GROUP_CONCAT(DISTINCT m.prod_desc ORDER BY m.prod_desc SEPARATOR ', ') AS products,
            GROUP_CONCAT(DISTINCT c.comp_name ORDER BY c.comp_name SEPARATOR ', ') AS companies

        FROM (
            SELECT 
                trans_dt,
                branch_id,
                ro_no,
                fwd_no,
                SUM(fwd_qty) AS fwd_qty,
                fwd_status,
                fin_yr
            FROM tdf_payment_forward
            WHERE branch_id = ?
              AND trans_dt BETWEEN ? AND ?
            GROUP BY 
                trans_dt,
                branch_id,
                ro_no,
                fwd_no,
                fwd_status,
                fin_yr
        ) f

        JOIN md_district b 
            ON f.branch_id = b.district_code

        JOIN td_purchase p 
            ON f.ro_no = p.ro_no

        JOIN mm_product m 
            ON p.prod_id = m.prod_id

        JOIN mm_company_dtls c 
            ON p.comp_id = c.comp_id

        GROUP BY 
            f.trans_dt,
            b.district_name,
            f.ro_no,p.ro_dt,
            f.fwd_no,
            f.fwd_qty,
            f.fwd_status,
            f.fin_yr

        ORDER BY 
            b.district_name,
            f.trans_dt
        ";

        $query = $this->db->query($sql, [$branch_id, $frm_date, $to_date]);

    } else {

        // ALL branches
        $sql = "
        SELECT 
            f.trans_dt,
            b.district_name,
            f.ro_no,p.ro_dt,
            f.fwd_no,
            f.fwd_qty,
            f.fwd_status,
            f.fin_yr,

            GROUP_CONCAT(DISTINCT m.prod_desc ORDER BY m.prod_desc SEPARATOR ', ') AS products,
            GROUP_CONCAT(DISTINCT c.comp_name ORDER BY c.comp_name SEPARATOR ', ') AS companies

        FROM (
            SELECT 
                trans_dt,
                branch_id,
                ro_no,
                fwd_no,
                SUM(fwd_qty) AS fwd_qty,
                fwd_status,
                fin_yr
            FROM tdf_payment_forward
            WHERE trans_dt BETWEEN ? AND ?
            GROUP BY 
                trans_dt,
                branch_id,
                ro_no,
                fwd_no,
                fwd_status,
                fin_yr
        ) f

        JOIN md_district b 
            ON f.branch_id = b.district_code

        JOIN td_purchase p 
            ON f.ro_no = p.ro_no

        JOIN mm_product m 
            ON p.prod_id = m.prod_id

        JOIN mm_company_dtls c 
            ON p.comp_id = c.comp_id

        GROUP BY 
            f.trans_dt,
            b.district_name,
            f.ro_no,p.ro_dt,
            f.fwd_no,
            f.fwd_qty,
            f.fwd_status,
            f.fin_yr

        ORDER BY 
            b.district_name,
            f.trans_dt
        ";

        $query = $this->db->query($sql, [$frm_date, $to_date]);
    }

    return $query->result();
}

    public function getallAdvfwdData($comp_id, $frm_date, $to_date, $branch_id)
    {

        if ($branch_id == 0) {

            $sql = "select e.COMP_NAME as comp_name,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            e.bank_name as cbank,e.bnk_branch_name as cbnk_branch_name,e.ac_no as cac_no,
            e.ifsc as cifsc,f.created_at,f.fwd_receipt_no
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls e,tdf_adv_fwd f
            where c.branch_id = b.id
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            and   a.comp_id = e.comp_id
            and   c.detail_receipt_no = f.detail_receipt_no
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   c.comp_pay_flag = 'Y'
            
            UNION
            select f.COMP_NAME,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name ,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            f.bank_name as cbank,f.bnk_branch_name as cbnk_branch_name,f.ac_no as cac_no,
            f.ifsc as cifsc,e.created_at,e.fwd_receipt_no
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                        where c.branch_id = b.id
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and   c.comp_id = f.comp_id
                        and   a.adv_dtl_id = e.fwd_receipt_no
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   e.comp_pay_flag = 'Y'
                        ";
        } else {

            $sql = "select e.COMP_NAME as comp_name,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            e.bank_name as cbank,e.bnk_branch_name as cbnk_branch_name,e.ac_no as cac_no,
            e.ifsc as cifsc
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls e
            where c.branch_id = b.id
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            and   a.comp_id = e.comp_id
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   c.comp_pay_flag = 'Y'
            
            UNION
            select f.COMP_NAME,c.qty, a.trans_dt,a.receipt_no,a.adv_receive_no,c.branch_id,b.branch_name,c.prod_id,d.PROD_DESC,c.ro_no,c.fo_no,a.adv_amt,
            (select DISTINCT f.fo_number from mm_fo_master f where  c.fo_no=f.fi_id) fo_number ,(select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name ,
			(select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)ac_no,
            f.bank_name as cbank,f.bnk_branch_name as cbnk_branch_name,f.ac_no as cac_no,
            f.ifsc as cifsc
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                        where c.branch_id = b.id
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and   c.comp_id = f.comp_id
                        and   a.adv_dtl_id = e.fwd_receipt_no
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        AND   e.branch_id  = '$branch_id'
                        and   a.comp_id = '$comp_id'
                        and   e.comp_pay_flag = 'Y'
                        ";
        }
        $q = $this->db->query($sql);
        return $q->result();
    }



    public function getallAdvData_summary($comp_id, $frm_date, $to_date, $memoNumber)
    {

        if ($memoNumber == null) {

            if($comp_id==1||$comp_id==10||$comp_id==11 || $comp_id==9){


                $sql = "select sum(a.adv_amt)adv_amt,f.COMP_NAME,sum(c.qty)qty,rate,
                (select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
                CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
                from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls f
                where c.branch_id = b.id
                and   a.adv_dtl_id = c.receipt_no
                and   a.comp_id =f.comp_id
                and   a.adv_receive_no = c.detail_receipt_no
                and   c.prod_id = d.PROD_ID
                and   a.trans_dt between '$frm_date' and '$to_date'
                and   a.comp_id = '$comp_id'
                and a.fin_yr=c.fin_yr
                and   c.comp_pay_flag = 'Y'
                group by fo_name,fo_number,f.short_name
                UNION
                select sum(a.adv_amt)adv_amt,f.short_name,sum(c.qty)qty,rate,
                (select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
                CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
                            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                            where c.branch_id = b.id
                            and   a.adv_receive_no = c.detail_receipt_no
                            and   c.prod_id = d.PROD_ID
                            and   a.adv_dtl_id = e.fwd_receipt_no
                            and   c.detail_receipt_no = e.detail_receipt_no
                            and   a.trans_dt between '$frm_date' and '$to_date'
                            and   a.comp_id = '$comp_id'
                            and   a.comp_id =f.comp_id
                            and a.fin_yr=c.fin_yr
                            and   e.comp_pay_flag = 'Y'
                            group by fo_name,fo_number,f.short_name";

            }else{
                    //     $sql = "select c.branch_id, b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
                    //    from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
                    //     where c.branch_id = b.id
                    //     and   a.adv_dtl_id = c.receipt_no
                    //     and   a.adv_receive_no = c.detail_receipt_no
                    //     and   c.prod_id = d.PROD_ID
                    //     and a.fin_yr=c.fin_yr
                    //     and   a.trans_dt between '$frm_date' and '$to_date'
                    //     and   a.comp_id = '$comp_id'
                    //     and   c.comp_pay_flag = 'Y'
                    //     group by b.branch_name,c.branch_id
                    //     UNION
                    //     select c.branch_id,b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
                    
                    //                 from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
                    //                 where c.branch_id = b.id
                    //                 and   a.adv_receive_no = c.detail_receipt_no
                    //                 and   c.prod_id = d.PROD_ID
                    //                 and a.fin_yr=c.fin_yr
                    //                 and   a.adv_dtl_id = e.fwd_receipt_no
                    //                 and   c.detail_receipt_no = e.detail_receipt_no
                    //                 and   a.trans_dt between '$frm_date' and '$to_date'
                    //                 and   a.comp_id = '$comp_id'
                    //                 and   e.comp_pay_flag = 'Y'
                    //                 group by b.branch_name,c.branch_id";
                    $sql = "select c.branch_id, b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
                       from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
                        where c.branch_id = b.id
                        and   a.adv_dtl_id = c.receipt_no
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and a.fin_yr=c.fin_yr
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   c.comp_pay_flag = 'Y'
                        group by b.branch_name,c.branch_id
                        UNION
                        select c.branch_id,b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
                    
                                    from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
                                    where c.branch_id = b.id
                                    and   a.adv_receive_no = c.detail_receipt_no
                                    and   c.prod_id = d.PROD_ID
                                    and a.fin_yr=c.fin_yr
                                    and   a.adv_dtl_id = e.fwd_receipt_no
                                    and   c.detail_receipt_no = e.detail_receipt_no
                                    and   a.trans_dt between '$frm_date' and '$to_date'
                                    and   a.comp_id = '$comp_id'
                                    and   e.comp_pay_flag = 'Y'
                                    group by b.branch_name,c.branch_id";


            }
        } else {


            if($comp_id==1||$comp_id==10||$comp_id==11||$comp_id==9){

            //     $sql = "select sum(a.adv_amt)adv_amt,f.COMP_NAME,sum(c.qty)qty,rate,
            //     (select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
            //     CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
            // from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls f
            // where c.branch_id = b.id
            // and   a.memo_no='$memoNumber'
            // and   a.adv_dtl_id = c.receipt_no
            // and   a.adv_receive_no = c.detail_receipt_no
            // and   c.prod_id = d.PROD_ID
            // and a.fin_yr=c.fin_yr
            // and   a.trans_dt between '$frm_date' and '$to_date'
            // and   a.comp_id = '$comp_id'
            // and   a.comp_id =f.comp_id
            // and   c.comp_pay_flag = 'Y'
            // group by fo_name,fo_number,f.short_name
            // UNION
            // select sum(a.adv_amt)adv_amt,f.short_name,sum(c.qty)qty,rate,
            // (select f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
            // CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
            //             from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
            //             where c.branch_id = b.id
            //             and   a.memo_no='$memoNumber'
            //             and   a.adv_receive_no = c.detail_receipt_no
            //             and   c.prod_id = d.PROD_ID
            //             and   a.adv_dtl_id = e.fwd_receipt_no
            //             and a.fin_yr=c.fin_yr
            //             and   c.detail_receipt_no = e.detail_receipt_no
            //             and   a.trans_dt between '$frm_date' and '$to_date'
            //             and   a.comp_id = '$comp_id'
            //             and   a.comp_id =f.comp_id
            //             and   e.comp_pay_flag = 'Y'
            //              group by fo_name,fo_number,f.short_name";
            $sql = "select sum(a.adv_amt)adv_amt,f.COMP_NAME,sum(c.qty)qty,rate,
                (select DISTINCT f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
                CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,mm_company_dtls f
            where c.branch_id = b.id
            and   a.memo_no='$memoNumber'
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   a.comp_id =f.comp_id
            and   c.comp_pay_flag = 'Y'
            group by fo_name,fo_number,f.short_name
            UNION
            select sum(a.adv_amt)adv_amt,f.short_name,sum(c.qty)qty,rate,
            (select f.fo_name  from mm_fo_master f where  c.fo_no=f.fi_id)fo_name,
            CONCAT(CONCAT(b.branch_name,' -' ),(select DISTINCT f.fo_number  from mm_fo_master f where  c.fo_no=f.fi_id))fo_number
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e,mm_company_dtls f
                        where c.branch_id = b.id
                        and   a.memo_no='$memoNumber'
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        and   a.adv_dtl_id = e.fwd_receipt_no
                      
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   a.comp_id =f.comp_id
                        and   e.comp_pay_flag = 'Y'
                         group by fo_name,fo_number,f.short_name";


            }else{


            // $sql = "select c.branch_id, b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
            // from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
            // where c.branch_id = b.id
            // and   a.memo_no='$memoNumber'
            // and   a.adv_dtl_id = c.receipt_no
            // and   a.adv_receive_no = c.detail_receipt_no
            // and   c.prod_id = d.PROD_ID
            // and a.fin_yr=c.fin_yr
            // and   a.trans_dt between '$frm_date' and '$to_date'
            // and   a.comp_id = '$comp_id'
            // and   c.comp_pay_flag = 'Y'
            // group by b.branch_name,c.branch_id
            // UNION
            // select c.branch_id,b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
          
            //             from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
            //             where c.branch_id = b.id
            //             and   a.memo_no='$memoNumber'
            //             and   a.adv_receive_no = c.detail_receipt_no
            //             and   c.prod_id = d.PROD_ID
            //             and a.fin_yr=c.fin_yr
            //             and   a.adv_dtl_id = e.fwd_receipt_no
            //             and   c.detail_receipt_no = e.detail_receipt_no
            //             and   a.trans_dt between '$frm_date' and '$to_date'
            //             and   a.comp_id = '$comp_id'
            //             and   e.comp_pay_flag = 'Y'
            //              group by b.branch_name,c.branch_id";
            $sql = "select c.branch_id, b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
            from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d
            where c.branch_id = b.id
            and   a.memo_no='$memoNumber'
            and   a.adv_dtl_id = c.receipt_no
            and   a.adv_receive_no = c.detail_receipt_no
            and   c.prod_id = d.PROD_ID
            
            and   a.trans_dt between '$frm_date' and '$to_date'
            and   a.comp_id = '$comp_id'
            and   c.comp_pay_flag = 'Y'
            group by b.branch_name,c.branch_id
            UNION
            select c.branch_id,b.branch_name,sum(a.adv_amt)adv_amt,sum(c.qty)qty,rate
          
                        from tdf_company_advance a, md_branch b,td_adv_details c,mm_product d,tdf_adv_fwd e
                        where c.branch_id = b.id
                        and   a.memo_no='$memoNumber'
                        and   a.adv_receive_no = c.detail_receipt_no
                        and   c.prod_id = d.PROD_ID
                        
                        and   a.adv_dtl_id = e.fwd_receipt_no
                        and   c.detail_receipt_no = e.detail_receipt_no
                        and   a.trans_dt between '$frm_date' and '$to_date'
                        and   a.comp_id = '$comp_id'
                        and   e.comp_pay_flag = 'Y'
                         group by b.branch_name,c.branch_id";
        }

    }
        $q = $this->db->query($sql);
        return $q->result();
    }

    public function getCompanyPayment($comp_id, $frm_date, $to_date, $refereceNo=null)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        /* $q= $this->db->query("
                        select a.pay_dt,c.district_name,a.pur_inv_no,b.PROD_DESC,a.pur_ro, SUM(a.qty) as qty, SUM(a.rate_amt) as rate_amt, SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt, SUM(a.net_amt) as net_amt,
                        (select c.district_name from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br )br_dist,
                        (select h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm,
                        (select j.bank_name from mm_feri_bank j where j.sl_no=a.bnk_ac_cd)bnk
                        from tdf_company_payment a, mm_product b,md_district c
                        where a.comp_id=$comp_id
                        and b.PROD_ID=a.prod_id
                        and a.district=c.district_code
                        and a.net_amt > 0
                        and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                        group by  a.pur_ro,a.pur_inv_no
                    ");  */
    if($refereceNo==""||$refereceNo==null){


        $q = $this->db->query("
                        select d.COMP_NAME as comp_name,a.pay_dt,c.district_name,a.pur_inv_no,e.invoice_dt,a.paid_id,b.PROD_DESC,a.pur_ro, SUM(a.qty) as qty,
                        (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
                        SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt, SUM(a.net_amt) as net_amt,
                        (select DISTINCT c.district_name from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br )br_dist,
                        (select DISTINCT h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm,
                        (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bnk_id)bnk,
                        (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bnk_id)bnk_branch_name,
                        (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bnk_id)acc_num,
                        d.bank_name as cbank,d.bnk_branch_name as cbnk_branch_name,d.ac_no as cac_no,
                        d.ifsc as cifsc
                        from tdf_company_payment a, mm_product b,md_district c,mm_company_dtls d,td_purchase e
                        where a.comp_id=$comp_id
                        and b.PROD_ID=a.prod_id
                        and a.district=c.district_code
                        and a.comp_id=d.comp_id
                        and a.pur_inv_no=e.invoice_no
                        and a.pur_ro=e.ro_no
                        and a.net_amt > 0
                        and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                        AND a.fin_yr =  $fin_id
                        group by  a.pur_ro,a.pur_inv_no,a.paid_id
                        order by  c.district_name,a.pay_dt
                    ");


    }else{
        $q = $this->db->query("
                            select d.COMP_NAME as comp_name,a.pay_dt,c.district_name,a.pur_inv_no,e.invoice_dt,a.paid_id,b.PROD_DESC,a.pur_ro, SUM(a.qty) as qty,
                            (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
                            SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt, SUM(a.net_amt) as net_amt,
                            (select DISTINCT c.district_name from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br )br_dist,
                            (select DISTINCT h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm,
                            (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bnk_id)bnk,
                            (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bnk_id)bnk_branch_name,
                            (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bnk_id)acc_num,
                            d.bank_name as cbank,d.bnk_branch_name as cbnk_branch_name,d.ac_no as cac_no,
                            d.ifsc as cifsc
                            from tdf_company_payment a, mm_product b,md_district c,mm_company_dtls d,td_purchase e
                            where a.comp_id=$comp_id
                            and a.ref_no='".$refereceNo."'
                            and b.PROD_ID=a.prod_id
                            and a.district=c.district_code
                            and a.comp_id=d.comp_id
                            and a.pur_inv_no=e.invoice_no
                            and a.pur_ro=e.ro_no
                            and a.net_amt > 0
                            and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                            AND a.fin_yr =  $fin_id
                            group by  a.pur_ro,a.pur_inv_no,a.paid_id
                            order by  c.district_name,a.pay_dt
                        ");
    }
        return $q->result();
    }
    ////***/
    public function getadvCompanyPayment($comp_id, $frm_date, $to_date, $refereceNo=null)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        
    if($refereceNo==""||$refereceNo==null){

        $q = $this->db->query("select d.COMP_NAME as comp_name,a.trans_dt,c.district_name,
        SUM(a.adv_amt) as taxable_amt, round(SUM(0.001*a.adv_amt),2) as tds_amt, SUM(a.adv_amt)-round(SUM(0.001*a.adv_amt),2) as net_amt,
        (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
        (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
        (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)acc_num,
        d.bank_name as cbank,d.bnk_branch_name as cbnk_branch_name,
        (select DISTINCT k.ac_no from td_prod_comp_cat_acc k ,mm_product z  where k.cat_id=z.prod_type and k.comp_id=a.comp_id and z.prod_id=x.prod_id) as cac_no,
        (select DISTINCT k.ifsc from td_prod_comp_cat_acc k ,mm_product z  where k.cat_id=z.prod_type and k.comp_id=a.comp_id and z.prod_id=x.prod_id) as cifsc
        from tdf_company_advance a,md_district c,mm_company_dtls d,td_adv_details x
        where a.comp_id=$comp_id
       and a.adv_receive_no=x.detail_receipt_no
        and c.district_code=x.branch_id
        and a.comp_id=d.comp_id
        and a.trans_dt >= '$frm_date' and a.trans_dt <= '$to_date'
        AND a.fin_yr = $fin_id
        group by x.branch_id,bnk,bnk_branch_name,acc_num,cac_no
        order by x.branch_id;");

    }else{
        $q = $this->db->query("select d.COMP_NAME as comp_name,a.trans_dt,c.district_name,
        SUM(a.adv_amt) as taxable_amt, round(SUM(0.001*a.adv_amt),2) as tds_amt, SUM(a.adv_amt)-round(SUM(0.001*a.adv_amt),2) as net_amt,
        (select DISTINCT j.bank_name from mm_feri_bank j where j.sl_no=a.bank)bnk,
        (select DISTINCT j.branch_name from mm_feri_bank j where j.sl_no=a.bank)bnk_branch_name,
        (select DISTINCT j.ac_no from mm_feri_bank j where j.sl_no=a.bank)acc_num,
        d.bank_name as cbank,d.bnk_branch_name as cbnk_branch_name,
        (select DISTINCT k.ac_no from td_prod_comp_cat_acc k ,mm_product z  where k.cat_id=z.prod_type and k.comp_id=a.comp_id and z.prod_id=x.prod_id) as cac_no,
        (select DISTINCT k.ifsc from td_prod_comp_cat_acc k ,mm_product z  where k.cat_id=z.prod_type and k.comp_id=a.comp_id and z.prod_id=x.prod_id) as cifsc
        from tdf_company_advance a,md_district c,mm_company_dtls d,td_adv_details x
        where a.comp_id=$comp_id
        and a.memo_no='$refereceNo'
       and a.adv_receive_no=x.detail_receipt_no
        and c.district_code=x.branch_id
        and a.comp_id=d.comp_id
        and a.trans_dt >= '$frm_date' and a.trans_dt <= '$to_date'
        AND a.fin_yr = $fin_id
        group by x.branch_id,bnk,bnk_branch_name,acc_num,cac_no
        order by x.branch_id;");

    }
        return $q->result();
    }
    ////**** */ */
    public function getpaymentsummary($comp_id, $frm_date, $to_date, $refereceNo)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        if($refereceNo==null||$refereceNo==""){

                    $q = $this->db->query("select y.type_name,SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
                                          SUM(a.net_amt) as net_amt,
                                            x.bank_name bnk,x.bnk_branch_name bnk_branch_name,
                                           x.ac_no acc_num,x.ifsc as cifsc
                                           from tdf_company_payment a, mm_product b,md_district c,mm_company_dtls d,td_purchase e,td_prod_comp_cat_acc x,mm_product_type y
                                           where a.comp_id=$comp_id
                                           and b.PROD_ID=a.prod_id
                                           and a.district=c.district_code
                                           and a.comp_id=d.comp_id
                                           and a.pur_ro=e.ro_no
                                            and d.comp_id=x.comp_id
                                            and b.prod_type=x.cat_id
                                           and b.prod_type=y.id
                                           and a.net_amt > 0
                                           and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                                           AND a.fin_yr =  $fin_id
                                         group by  y.type_name,x.bank_name ,x.bnk_branch_name ,x.ac_no ,x.ifsc");
        }else{
            $q = $this->db->query("select y.type_name,SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
            SUM(a.net_amt) as net_amt,
              x.bank_name bnk,x.bnk_branch_name bnk_branch_name,
             x.ac_no acc_num,x.ifsc as cifsc
             from tdf_company_payment a, mm_product b,md_district c,mm_company_dtls d,td_purchase e,td_prod_comp_cat_acc x,mm_product_type y
             where a.comp_id=$comp_id
             and b.PROD_ID=a.prod_id
             and a.district=c.district_code
             and a.comp_id=d.comp_id
             and a.pur_inv_no=e.invoice_no
              and d.comp_id=x.comp_id
              and b.prod_type=x.cat_id
             and b.prod_type=y.id
             and a.net_amt > 0
             and  a.ref_no='".$refereceNo."'
             and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
             AND a.fin_yr =  $fin_id
           group by  y.type_name,x.bank_name ,x.bnk_branch_name ,x.ac_no ,x.ifsc");  
        }
    
        return $q->result();
    }


    /***** */
    public function getpayadvummary($comp_id, $frm_date, $to_date, $refereceNo)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
    if($refereceNo==null||$refereceNo==""){
        
     $q = $this->db->query("select y.type_name,SUM(a.adv_amt) as taxable_amt,ROUND( SUM(0.001 *a.adv_amt),2) as tds_amt,d.comp_name,
     SUM(a.adv_amt) - ROUND( SUM(0.001 *a.adv_amt),2)as net_amt,
      x.bank_name bnk,x.bnk_branch_name bnk_branch_name,t.bank_name benfed_bnk,t.ac_no,t.bank_name,t.branch_name,
     x.ac_no acc_num,x.ifsc as cifsc
     from tdf_company_advance a, mm_product b,md_district c,mm_company_dtls d,td_prod_comp_cat_acc x,mm_product_type y,td_adv_details z,mm_feri_bank t
     where a.comp_id=$comp_id
     and b.PROD_ID=z.prod_id
     and a.adv_receive_no=z.detail_receipt_no
     and a.branch_id=c.district_code
     and a.comp_id=d.comp_id
     and a.bank=t.sl_no
     and d.comp_id=x.comp_id
     and x.comp_id=z.comp_id
     and b.prod_type=x.cat_id
     and b.prod_type=y.id
     and a.trans_dt >= '$frm_date' and a.trans_dt <= '$to_date'
     AND a.fin_yr = $fin_id
   group by  y.type_name,x.bank_name ,x.bnk_branch_name ,x.ac_no ,x.ifsc,d.comp_name");
  
    }else{
        $q = $this->db->query("select y.type_name,SUM(a.adv_amt) as taxable_amt,ROUND( SUM(0.001 *a.adv_amt),2) as tds_amt,d.comp_name,
        SUM(a.adv_amt) - ROUND( SUM(0.001 *a.adv_amt),2)as net_amt,
      x.bank_name bnk,x.bnk_branch_name bnk_branch_name,t.bank_name benfed_bnk,t.ac_no,t.bank_name,t.branch_name,
     x.ac_no acc_num,x.ifsc as cifsc
     from tdf_company_advance a, mm_product b,md_district c,mm_company_dtls d,td_prod_comp_cat_acc x,mm_product_type y,td_adv_details z,mm_feri_bank t
     where a.comp_id=$comp_id
     and a.memo_no='$refereceNo'
     and b.PROD_ID=z.prod_id
     and a.adv_receive_no=z.detail_receipt_no
     and a.branch_id=c.district_code
     and a.comp_id=d.comp_id
     and a.bank=t.sl_no
     and d.comp_id=x.comp_id
     and x.comp_id=z.comp_id
     and b.prod_type=x.cat_id
     and b.prod_type=y.id
     and a.trans_dt >= '$frm_date' and a.trans_dt <= '$to_date'
     AND a.fin_yr = $fin_id
   group by  y.type_name,x.bank_name ,x.bnk_branch_name ,x.ac_no ,x.ifsc,d.comp_name");
  
    }
    return $q->result();
}
    /***** */
    public function getCompanyPayment_district_name($comp_id, $frm_date, $to_date,$refereceNo=null)
    {
        
        if($comp_id==1 ||$comp_id==10||$comp_id==11 ){
            if($refereceNo==null||$refereceNo==""){

            
            $q = $this->db->query("
            select SUM(a.qty) as qty,f.short_name,
            (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
            SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
            SUM(a.net_amt) as net_amt,
            (select DISTINCT h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm,
            (select DISTINCT h.fo_number from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_num
            from tdf_company_payment a, mm_product b,md_district c,mm_company_dtls f
            where a.comp_id=$comp_id
            and   a.comp_id =f.comp_id
            and b.PROD_ID=a.prod_id
            and a.district=c.district_code
            and a.net_amt > 0
            and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
            group by fo_nm
            order by fo_nm
        ");

            }else{
                $q = $this->db->query("
                select SUM(a.qty) as qty,
                (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
                SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
                SUM(a.net_amt) as net_amt,
                (select DISTINCT h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm
                from tdf_company_payment a, mm_product b,md_district c
                where a.comp_id=$comp_id
                and a.ref_no='".$refereceNo."'
                and b.PROD_ID=a.prod_id
                and a.district=c.district_code
                and a.net_amt > 0
                and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                group by fo_nm
                order by fo_nm
            ");
            }

        }else{

        
            if($refereceNo==null||$refereceNo==""){
        $q = $this->db->query("
                        select c.district_name, SUM(a.qty) as qty,
                        (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
                        SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
                        SUM(a.net_amt) as net_amt
                        from tdf_company_payment a, mm_product b,md_district c
                        where a.comp_id=$comp_id
                        and b.PROD_ID=a.prod_id
                        and a.district=c.district_code
                        and a.net_amt > 0
                        and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                        group by  c.district_name
                        order by  c.district_name
                    ");
            }else{
                $q = $this->db->query("
                select c.district_name, SUM(a.qty) as qty,
                (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt, 
                SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt,
                SUM(a.net_amt) as net_amt
                from tdf_company_payment a, mm_product b,md_district c
                where a.comp_id=$comp_id
                and a.ref_no='".$refereceNo."'
                and b.PROD_ID=a.prod_id
                and a.district=c.district_code
                and a.net_amt > 0
                and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                group by  c.district_name
                order by  c.district_name
            "); 
            }

        }
        return $q->result();
    }


    public function totalCompanyPaymentVoucher($comp_id, $frm_date, $to_date, $refereceNo = null)
    {
       
        if($refereceNo==""||$refereceNo==null){
        $q = $this->db->query("
                        select SUM(a.taxable_amt) as taxable_amt,
                        SUM(a.tds_amt) as tds_amt, 
                        SUM(a.net_amt) as net_amt
                        from tdf_company_payment a, mm_product b,md_district c
                        where a.comp_id=$comp_id
                        and b.PROD_ID=a.prod_id
                        and a.district=c.district_code
                        and a.net_amt > 0
                        and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
                        
                    ");

        }else{
          
            $q = $this->db->query("
            select SUM(a.taxable_amt) as taxable_amt,
            SUM(a.tds_amt) as tds_amt, 
            SUM(a.net_amt) as net_amt
            from tdf_company_payment a, mm_product b,md_district c
            where a.comp_id=$comp_id
            and a.ref_no='".$refereceNo."'
            
            and b.PROD_ID=a.prod_id
            and a.district=c.district_code
            and a.net_amt > 0
            and a.pay_dt >= '$frm_date' and a.pay_dt <= '$to_date'
            
        ");
        }
        return $q->row();
    }

    //Function for overdue list report 1st part for HO ,2nd part for branch
    // function overdue_list_model($date,$comp_id)    
    function overdue_list_model($frmdate,$todate,$comp_id)     
    {

        $branciId=$this->session->userdata('loggedin')['branch_id'];
        if($branciId == 342){
        
    $query = $this->db->query("SELECT 
        a.br, b.branch_name,'' AS soc_id,
        '' AS soc_name,a.ro_no AS sale_ro,
        a.prod_id, d.prod_desc,'' AS trans_do,a.trans_dt AS do_dt,
        a.no_of_days,a.due_dt AS sale_due_dt,
        a.qty, a.unit, e.unit_name,
        a.tot_amt AS round_tot_amt,
        SUM(f.paid_amt) AS paid_amt,
        a.tot_amt - IFNULL(SUM(f.paid_amt),0) AS due_amt
    FROM 
        td_purchase a
    JOIN 
        md_branch b ON a.br = b.id
    JOIN 
        mm_product d ON a.prod_id = d.prod_id
    JOIN 
        mm_unit e ON a.unit = e.id
    LEFT JOIN 
        tdf_company_payment f ON a.ro_no = f.pur_ro
    WHERE 
       
        a.trans_dt between '$frmdate' and '$todate'
        AND a.comp_id = $comp_id
          AND '$todate'>a.due_dt 
        AND a.adv_status='N'
    GROUP BY  a.br,b.branch_name,
        a.ro_no, a.prod_id,d.prod_desc,
        a.due_dt, a.trans_dt,
        a.qty, a.unit,e.unit_name
        HAVING  a.tot_amt - IFNULL(SUM(f.paid_amt),0) >10");
    
        }else{
            $query = $this->db->query("SELECT 
        a.br, b.branch_name,'' AS soc_id,
        '' AS soc_name,a.ro_no AS sale_ro,
        a.prod_id, d.prod_desc,'' AS trans_do,a.trans_dt AS do_dt,
        a.no_of_days,a.due_dt AS sale_due_dt,
        a.qty, a.unit, e.unit_name,
        a.tot_amt AS round_tot_amt,
        SUM(f.paid_amt) AS paid_amt,
        a.tot_amt - IFNULL(SUM(f.paid_amt),0) AS due_amt
    FROM 
        td_purchase a
    JOIN 
        md_branch b ON a.br = b.id
    JOIN 
        mm_product d ON a.prod_id = d.prod_id
    JOIN 
        mm_unit e ON a.unit = e.id
    LEFT JOIN 
        tdf_company_payment f ON a.ro_no = f.pur_ro
    WHERE 
       
        a.trans_dt between '$frmdate' and '$todate'
        AND a.comp_id = $comp_id
          AND '$todate'>a.due_dt 
        AND a.adv_status='N'
        AND   a.br=$branciId
    GROUP BY  a.br,b.branch_name,
        a.ro_no, a.prod_id,d.prod_desc,
        a.due_dt, a.trans_dt,
        a.qty, a.unit,e.unit_name
        HAVING  a.tot_amt - IFNULL(SUM(f.paid_amt),0) >10");
            // $query = $this->db->query("SELECT a.br_cd,b.branch_name,a.soc_id,c.soc_name,a.sale_ro,a.prod_id,d.prod_desc,a.trans_do,a.do_dt,a.no_of_days,a.sale_due_dt, a.qty,a.unit,e.unit_name,a.round_tot_amt,sum(f.paid_amt)paid_amt,( a.round_tot_amt-sum(f.paid_amt) )due_amt
            //     FROM td_sale a,md_branch b,mm_ferti_soc c,mm_product d,mm_unit e,tdf_payment_recv f
            //     where a.br_cd = b.id
            //     and   a.soc_id = c.soc_id
            //     and   a.prod_id = d.prod_id
            //     and   a.unit    = e.id
            //     and   a.br_cd=$branciId
            //     and a.comp_id=$comp_id
            //     and a.trans_do=f.sale_invoice_no
            //     and   a.do_dt >='$frmdate'
            //     and   a.sale_due_dt < '$todate'
            //     group by a.br_cd,b.branch_name,a.soc_id,c.soc_name,a.sale_ro,a.prod_id,d.prod_desc,a.trans_do,a.do_dt,a.no_of_days,a.sale_due_dt, a.qty,a.unit,e.unit_name,a.round_tot_amt
            //     HAVING a.round_tot_amt-sum(f.paid_amt) >10");

        }
        return $query->result();
    }

///************************* */
function outstanding_list_model($frmdate,$todate,$comp_id)     
    {

        $branciId=$this->session->userdata('loggedin')['branch_id'];
        if($branciId == 342){
            $query = $this->db->query("SELECT 
            a.br,
            b.branch_name,
            '' AS soc_id,
        
            /* ✅ SOC names from td_sale (multiple allowed) */
            IFNULL((
                SELECT GROUP_CONCAT(DISTINCT t.soc_name ORDER BY t.soc_name SEPARATOR ', ')
                FROM td_sale s
                JOIN mm_ferti_soc t ON s.soc_id = t.soc_id
                WHERE s.sale_ro = a.ro_no
            ), '') AS soc_name,
        
            a.ro_no AS ro,
            a.ro_dt,
            a.invoice_no,
            a.invoice_dt,
            a.prod_id, 
            d.prod_desc,
            '' AS trans_do,
            a.trans_dt,
            a.no_of_days,
            a.due_dt,
            a.qty,
            a.unit,
            e.unit_name,
            a.tot_amt AS round_tot_amt,
        
            IFNULL(SUM(f.paid_amt),0) AS paid_amt,
            a.tot_amt - IFNULL(SUM(f.paid_amt),0) AS due_amt,
        
            /* ✅ Sale Qty (no equi join) */
            IFNULL((
                SELECT SUM(s.qty)
                FROM td_sale s
                WHERE s.sale_ro = a.ro_no
            ), 0) AS sale_qty
        
        FROM td_purchase a
        
        JOIN md_branch b 
            ON a.br = b.id
        
        JOIN mm_product d 
            ON a.prod_id = d.prod_id
        
        JOIN mm_unit e 
            ON a.unit = e.id
        
        LEFT JOIN tdf_company_payment f 
            ON a.ro_no = f.pur_ro
        
        WHERE 
            a.trans_dt BETWEEN '$frmdate' AND '$todate'
            AND a.comp_id = $comp_id
            AND a.adv_status = 'N'
        
        GROUP BY  
            a.br,
            b.branch_name,
            a.ro_no,
            a.ro_dt,
            a.invoice_no,
            a.invoice_dt,
            a.prod_id,
            d.prod_desc,
            a.trans_dt,
            a.no_of_days,
            a.due_dt,
            a.qty,
            a.unit,
            e.unit_name,
            a.tot_amt
        
        HAVING  
            a.tot_amt - IFNULL(SUM(f.paid_amt),0) > 10");
        
    
    
        }
        
        return $query->result();
    }

//************************ */
function outstanding_list_model_br($frmdate,$todate,$comp_id,$br)     
    {

        $branciId=$this->session->userdata('loggedin')['branch_id'];
        if($branciId != 342){
        
    $query = $this->db->query("SELECT
    a.br,
    b.branch_name,
    '' AS soc_id,

    h.soc_name AS soc_name,

    a.ro_no AS ro,
    a.ro_dt,

    g.trans_do AS invoice_no,
    g.do_dt AS invoice_dt,

    a.prod_id,
    d.prod_desc,

    '' AS trans_do,
    a.trans_dt,

    CASE 
        WHEN g.do_dt IS NOT NULL 
        THEN DATEDIFF(CURDATE(), g.do_dt)
        ELSE NULL
    END AS no_of_days,

    g.sale_due_dt AS due_dt,

    a.qty,
    a.unit,
    e.unit_name,

    IFNULL(g.tot_amt, 0) AS round_tot_amt,

    IFNULL(f.paid_amt, 0) AS paid_amt,

    IFNULL(g.tot_amt, 0) - IFNULL(f.paid_amt, 0) AS due_amt,

    IFNULL(
        (
            SELECT SUM(s.qty)
            FROM td_sale s
            WHERE s.sale_ro = a.ro_no
              AND s.prod_id = a.prod_id
        ), 
        0
    ) AS sale_qty

FROM td_purchase a

LEFT JOIN md_branch b
    ON a.br = b.id

LEFT JOIN mm_product d
    ON a.prod_id = d.prod_id

LEFT JOIN mm_unit e
    ON a.unit = e.id

LEFT JOIN td_sale g
    ON a.ro_no = g.sale_ro
    AND a.prod_id = g.prod_id

LEFT JOIN mm_ferti_soc h
    ON g.soc_id = h.soc_id

LEFT JOIN
(
    SELECT
        sale_invoice_no,
        SUM(paid_amt) AS paid_amt
    FROM tdf_payment_recv
    GROUP BY ro_no,sale_invoice_no 
) f
    ON g.trans_do  = f.sale_invoice_no

WHERE
    a.trans_dt BETWEEN '$frmdate' AND '$todate'
    AND a.comp_id = $comp_id
    AND a.adv_status = 'N'
    AND a.br = '$br'
    AND IFNULL(g.tot_amt, 0) - IFNULL(f.paid_amt, 0)>10
ORDER BY
    h.soc_name ASC,
    a.ro_no,
    a.prod_id");
    
        }
        
        return $query->result();
    }

//*******// */
    public function test($date){
        try {
            $this->db->reconnect();

            $sql = "CALL `p_due_register`(?,?,?)";

            $data_w = $this->db->query($sql, $date);
             
            $this->db->close();
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

   // ====================================active society===============================
    function active_society($fDate, $tDate,$dist=null){
        if($dist==''||$dist==null){
        $q=$this->db->query("SELECT distinct b.soc_id,d.district_name,b.soc_name,b.soc_add,b.gstin,b.email,b.ph_no,count(a.trans_do) as tot_invoice
        FROM td_sale a ,mm_ferti_soc b,md_district d
        WHERE a.soc_id=b.soc_id
        and a.br_cd=d.district_code
        and a.do_dt between '".$fDate."' and '".$tDate."'
        group by b.soc_id,d.district_name,b.soc_name,b.soc_add,b.gstin,b.email,b.ph_no
        order by d.district_name,b.soc_name");
        }else{
            $q=$this->db->query("SELECT distinct b.soc_id,d.district_name,b.soc_name,b.soc_add,b.gstin,b.email,b.ph_no,count(a.trans_do) as tot_invoice
            FROM td_sale a ,mm_ferti_soc b,md_district d
            WHERE a.soc_id=b.soc_id
            and a.br_cd=$dist
            and a.br_cd=d.district_code
            and a.do_dt between '".$fDate."' and '".$tDate."'
            group by b.soc_id,d.district_name,b.soc_name,b.soc_add,b.gstin,b.email,b.ph_no
            order by d.district_name,b.soc_name");  
        }
        return $q->result();
    }

    public function getCompanyPayment_due($dist,$comp_id, $frm_date, $to_date)
    {
        
        if($comp_id==1||$comp_id==10||$comp_id==11){
            
           
            $q = $this->db->query("select b.prod_desc,a.invoice_no,a.ro_no,a.ro_dt,a.tot_amt ,IFNULL((SELECT sum(c.paid_amt) FROM tdf_company_payment c
            WHERE c.pay_dt between '2022-08-01' and '2023-03-03'
            and c.district=335 and pur_ro =a.ro_no
            and c.comp_id=1 ),0)as Comp_pay
                    from td_purchase a,mm_product b
                    where a.br=$dist
                    and a.prod_id=b.prod_id
                    and a.comp_id=$comp_id
                    and a.trans_dt BETWEEN '$frm_date' and '$to_date' ");
        

        }else{

            $q = $this->db->query("select b.prod_desc,a.invoice_no,a.ro_no,a.ro_dt,a.tot_amt ,IFNULL((SELECT sum(c.paid_amt) FROM tdf_company_payment c
            WHERE c.pay_dt between '2022-08-01' and '2023-03-03'
            and c.district=335 and pur_ro =a.ro_no
            and c.comp_id=1 ),0)as Comp_pay
                    from td_purchase a,mm_product b
                    where a.br=$dist
                    and a.prod_id=b.prod_id
                    and a.comp_id=$comp_id
                    and a.trans_dt BETWEEN '$frm_date' and '$to_date' ");
      
           

        }
        return $q->result();
    }

    public function ComPaydistrictwise_due($comp_id, $frm_date, $to_date)
    {
        
        if($comp_id==1||$comp_id==10||$comp_id==11){
            $q  = $this->db->query("select district_name,sum(pur_amt) pur_amt,sum(taxable_amt) taxable_amt
            from( select c.district_name, SUM(a.qty) as qty,a.pur_inv_no,a.pur_ro,e.tot_amt as pur_amt,
            (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt,
                SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt, SUM(a.net_amt) as net_amt,
                (select DISTINCT h.fo_name from tdf_payment_forward g , mm_fo_master h where g.ro_no=a.pur_ro and g.paid_id=a.paid_id and g.fo_id=h.fi_id)fo_nm 
                from tdf_company_payment a, mm_product b,md_district c,td_purchase e 
                where a.comp_id=$comp_id and b.PROD_ID=a.prod_id 
                and a.pur_ro=e.ro_no and a.district=c.district_code 
                and a.net_amt > 0 and a.pay_dt >= '$frm_date' 
                and a.pay_dt <= '$to_date' 
                group by a.pur_inv_no,a.pur_ro 
                order by c.district_name)a group by district_name order by fo_nm"); 

        }else{
            $q  = $this->db->query("select district_name,sum(pur_amt) pur_amt,sum(taxable_amt) taxable_amt
            from( select c.district_name, SUM(a.qty) as qty,a.pur_inv_no,a.pur_ro,e.tot_amt as pur_amt,
            (select DISTINCT round(d.tot_amt/d.qty,3) from td_purchase d where d.ro_no=a.pur_ro and c.district_code=d.br ) as rate_amt,
                SUM(a.taxable_amt) as taxable_amt, SUM(a.tds_amt) as tds_amt, SUM(a.net_amt) as net_amt 
                from tdf_company_payment a, mm_product b,md_district c,td_purchase e 
                where a.comp_id=$comp_id and b.PROD_ID=a.prod_id 
                and a.pur_ro=e.ro_no and a.district=c.district_code 
                and a.net_amt > 0 and a.pay_dt >= '$frm_date' 
                and a.pay_dt <= '$to_date' 
                group by a.pur_inv_no,a.pur_ro 
                order by c.district_name)a group by district_name"); 

        }
        return $q->result();
    }

    public function dr_notebr($frm_date,$to_date){
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        $br     = $this->session->userdata['loggedin']['branch_id'];
               
        $q=$this->db->query("SELECT a.trans_dt,b.COMP_NAME,invoice_no,a.ro,a.recpt_no,c.soc_name,a.tot_amt,a.remarks 
                    FROM drnote_br a ,mm_company_dtls b ,mm_ferti_soc c
                    where a.comp_id=b.COMP_ID 
                    and a.soc_id=c.soc_id
                    and a.trans_dt between '$frm_date' and '$to_date' and a.branch_id='$br'");
        return $q->result();
    }

    public function tcs_payable($frm_date,$to_date,$op_dt){
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        $br     = $this->session->userdata['loggedin']['branch_id'];
        
        
        $q=$this->db->query("SELECT sum(tot_amt) sale_amt,a.soc_id,c.soc_name,
        (select sum(IFNULL(b.adv_amt,0)) from tdf_advance b
         where b.trans_dt between '$frm_date' and '$to_date' 
         and b.branch_id=a.br_cd and a.soc_id=b.soc_id 
         and b.trans_type='I'
         group by b.soc_id)
         + (select IFNULL(sum(x.paid_amt),0)FROM tdf_payment_recv x
         WHERE x.paid_dt BETWEEN '$frm_date' and '$to_date'
        AND x.branch_id = a.br_cd 
          and x.soc_id=c.soc_id
          and x.pay_type not in(6,2))adv_amt,
        (SELECT sum(e.tot_amt) FROM td_sale e  
          WHERE a.soc_id=e.soc_id and e.do_dt between '$op_dt' and '$to_date' and a.br_cd='$br' and a.soc_id=c.soc_id)sale_upto,
        (select sum(IFNULL(b.adv_amt,0)) from tdf_advance b 
           where b.trans_dt between '$op_dt' and '$to_date' 
           and b.branch_id=a.br_cd and a.soc_id=b.soc_id 
           and b.trans_type='I'
           group by b.soc_id)
           + (select IFNULL(sum(x.paid_amt),0) FROM tdf_payment_recv x
         WHERE x.paid_dt BETWEEN '$op_dt' and '$to_date'
        AND x.branch_id = a.br_cd 
          and x.soc_id=c.soc_id
          and x.pay_type not in(6,2))adv_amt_upto
            FROM td_sale a,mm_ferti_soc c
            WHERE a.do_dt between '$frm_date' and '$to_date' 
            and a.br_cd='$br'
            and a.soc_id=c.soc_id
            group by a.soc_id;"); 
        return $q->result();
    }

    public function get_prod_cat_sale_summary($comp_id, $frm_date, $to_date, $branch_id)
    {
        $fin_id = $this->session->userdata['loggedin']['fin_id'];
        if($comp_id == 0){
            $q = $this->db->query("SELECT x.type_name,a.do_dt,b.comp_name,sum(qty)qty,sum(a.taxable_amt)taxable_amt,sum(a.cgst)cgst,sum(a.sgst)sgst,sum(a.round_tot_amt)tot_amt
                    FROM td_sale a ,mm_company_dtls b,mm_product c,mm_product_type x
                    where c.prod_type=x.id
                    and a.prod_id=c.prod_id
                    and a.comp_id=b.comp_id
                    and a.do_dt between '$frm_date' and '$to_date'
                    and a.br_cd=$branch_id
                    group by x.type_name,a.do_dt,b.comp_name
                    order by a.do_dt,x.type_name;");

        }else{
            $q = $this->db->query("SELECT x.type_name,a.do_dt,b.comp_name,sum(qty)qty,sum(a.taxable_amt)taxable_amt,sum(a.cgst)cgst,sum(a.sgst)sgst,sum(a.round_tot_amt)tot_amt
                    FROM td_sale a ,mm_company_dtls b,mm_product c,mm_product_type x
                    where c.prod_type=x.id
                    and a.prod_id=c.prod_id
                    and a.comp_id=b.comp_id
                    and a.do_dt between '$frm_date' and '$to_date'
                    and a.br_cd=$branch_id
                    and a.comp_id=$comp_id
                    group by x.type_name,a.do_dt,b.comp_name
                    order by a.do_dt,x.type_name
                    ;");

        }
                    
    
        return $q->result();
    }

public function invoice_cnt($frm_date, $to_date){
    $q = $this->db->query("select district_name,
    f_minmax_do('$frm_date','$to_date',sum(frm_no),district_code)frm_no,
    f_maxdo('$frm_date','$to_date',sum(to_no),district_code)to_no,tot ,sum(cncl)cncl,sum(tot)-sum(cncl) netissue
    from(
    SELECT b.district_name,min(a.trans_no)frm_no,max(a.trans_no)to_no,count(*)tot ,0 cncl,b.district_code
    FROM td_sale a ,md_district b
    WHERE a.br_cd=b.district_code
    and a.do_dt between '$frm_date' and '$to_date'
    group by b.district_name
    UNION
    SELECT b.district_name,0,0,0 ,count(*) cncl,b.district_code
    FROM td_sale_cancel a ,md_district b
    WHERE a.br_cd=b.district_code
    and a.do_dt between '$frm_date' and '$to_date'
    group by b.district_name)x
    group by district_name
    order by district_name;");
    return $q->result();

}


}