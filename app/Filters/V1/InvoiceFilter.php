<?php

namespace App\Filters\V1;

use App\Filters\ApiFilter;
use Illuminate\Http\Request;

class InvoiceFilter extends ApiFilter{
    protected $safeParams = [
        'customerId'=>['eq'],
        'amount'=>['eq', 'lt' , 'gt', 'gte' , 'lte'],
        'status'=>['eq' , 'ne'],
        'billedDate'=>['eq', 'lt' , 'gt', 'gte' , 'lte'],
        'paidDate'=>['eq', 'lt' , 'gt', 'gte' , 'lte'],
    ];

    protected $columnMap = [
        "customerId" =>'customer_id',
        "billedDate" =>'billedDate',
        "paidDate" => "paidDate",
    ];

    protected $operatorMap = [
        'eq'=>'=',
        'gt'=> '>',
        'lt'=>'<',
        'gte'=>'>=',
        'lte'=>'<=',
        'ne' => '!=',
    ];

    public function transform(Request $request){
        $eloQuery = [];
        
        foreach($this->safeParams as $param=>$operators){

            $query = $request->query($param);   
            if(!isset($query)){
                continue;
            }

            $column = $this->columnMap[$param]?? $param;

            foreach($operators as $operator){

                if(isset($query[$operator])){

                    $eloQuery[] = [$column , $this->operatorMap[$operator] , $query[$operator]];
                }
            }

        }

        return $eloQuery;
    }
}