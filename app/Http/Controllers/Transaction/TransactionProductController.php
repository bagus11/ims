<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Master\ApprovalModel;
use App\Models\Master\CategoryModel;
use App\Models\Master\ProductModel;
use App\Models\Transaction\HistoryProduct_model;
use App\Models\Transaction\ItemRequestDetail;
use App\Models\Transaction\ItemRequestModel;
use App\Models\Transaction\PurchaseModel;
use App\Exports\StockMoveReport;
use App\Models\MasterLocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Mockery\Undefined;
use \Mpdf\Mpdf as PDF;
class TransactionProductController extends Controller
{
    function index() {
        return view('transaction.history_product.history_product-index');
    }
    // Query dasar Stock Move, dipakai tabel, PDF dan Excel supaya isinya selalu sama.
    private function stockMoveQuery($from, $to, $office = null, $product = null, $pic = null, $category = null) {
        $clean = function ($value) {
            return in_array($value, [null, '', '*', 'undefined', 'null'], true) ? null : $value;
        };
        $office   = $clean($office);
        $product  = $clean($product);
        $pic      = $clean($pic);
        $category = $clean($category);
        $start    = date('Y-m-d 00:00:00', strtotime($from));
        $end      = date('Y-m-d 00:00:00', strtotime($to . ' +1 day'));
        $user     = auth()->user();

        $query = HistoryProduct_model::with([
            'itemRelation',
            'desLocationRelation',
            'transactionRelation.userRelation',
            'locationRelation',
        ])
        ->where('created_at', '>=', $start)
        ->where('created_at', '<', $end)
        // satu baris per (transaksi, produk): data lama bisa tersimpan ganda
        ->whereIn('id', function ($sub) use ($start, $end) {
            $sub->from('history_product_model')
                ->selectRaw('MIN(id)')
                ->where('created_at', '>=', $start)
                ->where('created_at', '<', $end)
                ->groupBy('request_code', 'product_code');
        });

        if ($office !== null) {
            $query->where('source_location', $office);
        }
        if ($product !== null) {
            $productModel = ProductModel::find($product);
            $query->where('product_code', $productModel ? $productModel->product_code : '');
        }
        if ($pic !== null) {
            $query->whereHas('transactionRelation', function ($q) use ($pic) {
                $q->where('user_id', $pic);
            });
        }
        $isGm = $user->hasPermissionTo('get-only_gm-master_product');
        $query->whereHas('itemRelation', function ($q) use ($user, $isGm, $category) {
            if ($category !== null) {
                $q->where('category_id', $category);
            }
            if (!$isGm) {
                $q->where('department_id', $user->departement)
                  ->where('location_id', $user->kode_kantor);
            }
        });

        return $query->orderBy('id', 'desc');
    }
    function getHistoryProduct(Request $request) {
        ini_set('max_execution_time','60000');
        $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to'   => 'required|date_format:Y-m-d',
        ]);
        $data = $this->stockMoveQuery(
            $request->from,
            $request->to,
            $request->officeFilter,
            $request->productFilter,
            $request->reqFilter,
            $request->categoryFilter
        )->get();
        return response()->json([
            'data' => $data
        ]);
    }
    function export_stock_move($from, $to, $productFilter, $officeFilter, $reqFilter, $categoryFilter) {
        $rows = $this->stockMoveQuery($from, $to, $officeFilter, $productFilter, $reqFilter, $categoryFilter)->get();
        return Excel::download(new StockMoveReport($rows), 'Stock Move ' . $from . ' - ' . $to . '.xlsx');
    }
    function getHistoryProductDashboard(Request $request) {
        $user = auth()->user();
        $query = HistoryProduct_model::with([
            'itemRelation',
            'desLocationRelation',
            'transactionRelation.userRelation',
            'locationRelation',
            'transactionRelation',
        ]);
        $query->whereBetween(DB::raw('DATE(created_at)'), [$request->from, $request->to]);
        $query->whereIn('id', function ($sub) {
            $sub->from('history_product_model')
                ->selectRaw('MIN(id)')
                ->groupBy('request_code', 'product_code');
        });
        if ($user->hasPermissionTo('get-only_gm-master_product')) {
            $query->whereHas('itemRelation', function($query) {
                $query->where('department_id', 'like', '%%');
            });
        } else {
            $query->whereHas('itemRelation', function($query) use ($user) {
                $query->where('department_id', $user->departement);
            });
        }
        $query->orderBy('id', 'desc');
        $data = $query->get();
        return response()->json([
            'data' => $data
        ]);
    }
    function getTopRequestedProduct(Request $request) {
        $request->validate([
            'mode'        => 'nullable|in:weekly,monthly,custom',
            'from'        => 'required_if:mode,custom|nullable|date_format:Y-m-d',
            'to'          => 'required_if:mode,custom|nullable|date_format:Y-m-d|after_or_equal:from',
            'location_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
        ]);
        $mode = $request->mode ?: 'monthly';
        if ($mode == 'custom') {
            $from = Carbon::createFromFormat('Y-m-d', $request->from)->startOfDay();
            $to   = Carbon::createFromFormat('Y-m-d', $request->to)->startOfDay();
        } else {
            $to   = Carbon::today();
            $from = Carbon::today()->subDays($mode == 'weekly' ? 6 : 29);
        }

        // Satu baris per (transaksi, produk): history bisa berisi baris ganda untuk transaksi yang sama.
        $lines = DB::table('history_product_model as h')
            ->join('item_request_model as r', 'r.request_code', '=', 'h.request_code')
            ->where('r.request_type', 1)
            ->where('h.created_at', '>=', $from->toDateTimeString())
            ->where('h.created_at', '<', $to->copy()->addDay()->toDateTimeString())
            ->groupBy('h.product_code', 'h.request_code')
            ->select('h.product_code', 'h.request_code', DB::raw('MAX(h.quantity_request) as quantity_request'));

        $user  = auth()->user();
        $query = DB::table('product_model as p')
            ->joinSub($lines, 'l', 'l.product_code', '=', 'p.product_code');
        if ($user->hasPermissionTo('get-only_gm-master_product')) {
            if ($request->filled('location_id')) {
                $query->where('p.location_id', $request->location_id);
            }
        } else {
            $query->where('p.department_id', $user->departement)
                  ->where('p.location_id', $user->kode_kantor);
        }
        if ($request->filled('category_id')) {
            $query->where('p.category_id', $request->category_id);
        }
        $data = $query
            ->groupBy('p.id', 'p.product_code', 'p.name', 'p.uom', 'p.location_id')
            ->select(
                'p.product_code',
                'p.name',
                'p.uom',
                'p.location_id',
                DB::raw('COUNT(*) as transactions'),
                DB::raw('SUM(l.quantity_request) as quantity')
            )
            ->orderByDesc('transactions')
            ->orderByDesc('quantity')
            ->orderBy('p.name')
            ->limit(10)
            ->get();

        $locations = MasterLocation::whereIn('id', $data->pluck('location_id')->unique()->values())
            ->pluck('name', 'id');
        foreach ($data as $row) {
            $row->location     = $locations[$row->location_id] ?? '-';
            $row->transactions = (int) $row->transactions;
            $row->quantity     = (int) $row->quantity;
        }

        $categories = CategoryModel::query();
        if (!$user->hasPermissionTo('get-only_gm-master_product')) {
            $categories->where('department_id', $user->departement);
        }

        return response()->json([
            'data' => $data,
            'categories' => $categories->orderBy('name')->get(['id', 'name']),
            'from' => $from->toDateString(),
            'to'   => $to->toDateString(),
        ]);
    }
    function getPICReq(Request $request) {
       $data = ItemRequestModel::with('userRelation')->where('status', 6)
                                ->groupBy('user_id')
                                ->orderBy('created_at','desc')
                                ->get();
        return response()->json([
            'data'      => $data,
        ]);
    }
    function print_stock_move($from,$to,$productFilter,$officeFilter,$reqFilter, $categoryFilter) {
        ini_set('memory_limit', '900000M');
        ini_set('pcre.backtrack_limit', '10000000000');
        ini_set('pcre.recursion_limit', '10000000000');
        set_time_limit(60000);
            $data_stok = $this->stockMoveQuery($from, $to, $officeFilter, $productFilter, $reqFilter, $categoryFilter)->get();
            $data =[
                'data'=>$data_stok,
                'from'=>$from,
                'to'=>$to,
            ];
            $cetak              = view('transaction.history_product.report_stock',$data);
            $imageLogo          = '<img src="'.public_path('icon.png').'" width="70px" style="float: right;"/>';
            $header             = '';
            $header             .= '<table width="100%">
                                        <tr>
                                            <td style="padding-left:10px;">
                                                <span style="font-size: 16px; font-weight: bold;"> PT PRALON</span>
                                                <br>
                                                <span style="font-size:9px;">Synergy Building #08-08 Tangerang 15143 - Indonesia +62 21 304 38808</span>
                                            </td>
                                            <td style="width:33%"></td>
                                                <td style="width: 50px; text-align:right;">'.$imageLogo.'
                                            </td>
                                        </tr>

                                    </table>
                                    <hr>';

            $footer             = '<hr>
                                    <table width="100%" style="font-size: 10px;">
                                        <tr>
                                            <td width="90%" align="left"><b>Disclaimer</b><br>this document is strictly private, confidential and personal to recipients and should not be copied, distributed or reproduced in whole or in part, not passed to any third party.</td>
                                            <td width="10%" style="text-align: right;"> {PAGENO}</td>
                                        </tr>
                                    </table>';


                $mpdf           = new PDF();
                $mpdf->SetHTMLHeader($header);
                $mpdf->SetHTMLFooter($footer);
                $mpdf->AddPage(
                    'L', // L - landscape, P - portrait
                    '',
                    '',
                    '',
                    '',
                    5, // margin_left
                    5, // margin right
                    25, // margin top
                    20, // margin bottom
                    5, // margin header
                    5
                ); // margin footer
                $mpdf->WriteHTML($cetak);
                // Output a PDF file directly to the browser
                  if (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                $mpdf->Output('Report Stock'.'('.date('Y-m-d').').pdf', 'I');

    }
    function print_ir($request_code) {
        $request_code =  str_replace("&*.","/",$request_code);

        $detail = ItemRequestModel::with([
            'userRelation',
            'itemRelation',
            'locationRelation',
            'desLocationRelation',
            'approvalRelation',
        ])->where('request_code',$request_code)->first();
        // $countApproval = ApprovalModel::where('location_id',$request->des)->count();
        $log = ItemRequestDetail::with([
            'userRelation',
            'creatorRelation',
        ])->where('request_code',$request_code)->get();
        $data =[
            'log'=>$log,
            'detail'=>$detail,
            'request_code'=>$request_code,
        ];
        // dd(auth()->user()->roles->pluck('name')[0]);
        if(auth()->user()->roles->pluck('name')[0] =='User'){
            $cetak              = view('transaction.ir.report.report_ir_user',$data);
        }else{
            $cetak              = view('transaction.ir.report.report_ir',$data);
        }
        $imageLogo          = '<img src="'.public_path('icon.png').'" width="70px" style="float: right;"/>';
        $header             = '';
        $header             .= '<table width="100%">
                                        <tr>
                                        <td style="padding-left:10px;">
                                        <span style="font-size: 6px; font-weight: bold;margin-top:-10px"> '.$imageLogo.'</span>
                                        <br>
                                        <span style="font-size:8px;">Synergy Building #08-08</span>
                                        <br>
                                        <span style="font-size:8px;">Jl. Jalur Sutera Barat 17 Alam Sutera, Serpong Tangerang 15143 - Indonesia</span>
                                        <br>
                                        <span style="font-size:8px;">Tangerang 15143 - Indonesia +62 21 304 38808</span>
                                    </td>
                                        </tr>

                                    </table>
                                ';

        $footer             = '<hr>
                                <table width="100%" style="font-size: 10px;">
                                    <tr>
                                        <td width="90%" align="left"><b>Disclaimer</b><br>this document is strictly private, confidential and personal to recipients and should not be copied, distributed or reproduced in whole or in part, not passed to any third party.</td>
                                        <td width="10%" style="text-align: right;"> {PAGENO}</td>
                                    </tr>
                                </table>';


            $mpdf           = new PDF();
            $mpdf->SetHTMLHeader($header);
            $mpdf->SetHTMLFooter($footer);
            $mpdf->AddPage(
                'P', // L - landscape, P - portrait
                '',
                '',
                '',
                '',
                5, // margin_left
                5, // margin right
                25, // margin top
                20, // margin bottom
                5, // margin header
                5
            ); // margin footer
            $mpdf->WriteHTML($cetak);
            // Output a PDF file directly to the browser
           if (ob_get_level() > 0) {
                ob_end_clean();
            }
            $mpdf->Output('Report Wo'.'('.date('Y-m-d').').pdf', 'I');

    }
    function print_pr($request_code) {
        $request_code =  str_replace("&*.","/",$request_code);

        $detail = ItemRequestModel::with([
            'userRelation',
            'itemRelation',
            'locationRelation',
            'desLocationRelation',
            'approvalRelation',
        ])->where('request_code',$request_code)->first();
        // $countApproval = ApprovalModel::where('location_id',$request->des)->count();
        $log = ItemRequestDetail::with([
            'userRelation',
            'creatorRelation',

        ])->where('request_code',$request_code)->get();
        $logProduct =PurchaseModel::with(
            [
                'itemRelation',
                'transactionRelation'
            ]
        )->where('request_code', $request_code)->get();
        $data =[
            'log'=>$log,
            'detail'=>$detail,
            'request_code'=>$request_code,
            'logProduct'=>$logProduct,
        ];
        $cetak              = view('transaction.pr.report.report_pr',$data);
        $imageLogo          = '<img src="'.public_path('icon.png').'" width="70px" style="float: right;"/>';
        $header             = '';
        $header             .= '<table width="100%">
                                    <tr>
                                    <td style="padding-left:10px;">
                                    <span style="font-size: 6px; font-weight: bold;margin-top:-10px"> '.$imageLogo.'</span>
                                    <br>
                                    <span style="font-size:8px;">Synergy Building #08-08</span>
                                    <br>
                                    <span style="font-size:8px;">Jl. Jalur Sutera Barat 17 Alam Sutera, Serpong Tangerang 15143 - Indonesia</span>
                                    <br>
                                    <span style="font-size:8px;">Tangerang 15143 - Indonesia +62 21 304 38808</span>
                                </td>
                                    </tr>

                                </table>
                               ';

        $footer             = '<hr>
                                <table width="100%" style="font-size: 10px;">
                                    <tr>
                                        <td width="90%" align="left"><b>Disclaimer</b><br>this document is strictly private, confidential and personal to recipients and should not be copied, distributed or reproduced in whole or in part, not passed to any third party.</td>
                                        <td width="10%" style="text-align: right;"> {PAGENO}</td>
                                    </tr>
                                </table>';


            $mpdf           = new PDF();
            $mpdf->SetHTMLHeader($header);
            $mpdf->SetHTMLFooter($footer);
            $mpdf->AddPage(
                'P', // L - landscape, P - portrait
                '',
                '',
                '',
                '',
                5, // margin_left
                5, // margin right
                25, // margin top
                20, // margin bottom
                5, // margin header
                5
            ); // margin footer
            $mpdf->WriteHTML($cetak);
            // Output a PDF file directly to the browser
            // ob_clean();
              if (ob_get_level() > 0) {
                    ob_end_clean();
                }
            $mpdf->Output('Report Wo'.'('.date('Y-m-d').').pdf', 'I');

    }
}
