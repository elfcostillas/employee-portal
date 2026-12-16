<div>
    <div style="font-weight: bold;margin : 18px 0px;font-size: 16pt;">
       13th Month Pay
    </div>

    <label for="period_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select an option</label>
    <select wire:model.live="period_id" name="period_id" id="period_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
        <option value="" >Choose a period</option>
        @foreach($period_label as $period)
            <option value="{{$period->label_value}}"> {{ $period->label }} </option>
        @endforeach
    </select>
     @if($e)
        <?php
            $meme = [
                1 => "sad.jpg",
                2 => "sandaleee.png",
                3 => "anya.jpg"
            ];

            $randomIndex = rand(1,3);

            // dd($meme[$randomIndex])
            
        ?>

        <div style="width:100%">
            <img style="margin: 24px auto; width : 384px" src="{{ asset('/public/images/' . $meme[$randomIndex]) }}" alt="">
        <div>
        <!-- <div class="payslipBorder" style = "border:none;padding: 12px 12px;">

            <table border=1 style="font-family: Helvetica, Arial, sans-serif; width: 100%; border: 1px solid black;">
                <tr>
                    <td colSpan="2" style="text-align: center;font-weight: bold;"> &nbsp;</td>
                </tr>
                <tr>
                   
                    <td colSpan="2" style="text-align: center;font-weight: bold;"> 13th Month Pay </td>
                </tr>
                <tr>
                    <td colSpan="2" style="text-align: center;font-weight: bold;"> &nbsp;</td>
                </tr>
                <tr>
                    <td colspan=2 style="padding-left:18px;" > {{$e->emp_name }} </td>
                </tr>
                <tr>
                    <td colSpan="2" style="text-align: center;font-weight: bold;"> &nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align:right;">Net Pay : </td>
                    <td> </td>
                </tr>
                <tr>
                    <td></td>
                    <td style="border-bottom: 4px double black;text-align:center;font-weight: bold;padding-right:24px;font-size: 16pt;"> {{ number_format($e->net_pay, 2) }} </td>
                </tr>
                <tr>
                    
                    <td style="padding-left:18px;" > Period : </td>
                    <td></td>
                </tr>
                <tr>
                    
                    <td colspan=2  style="padding-left:18px;font-weight: bold;" > {{$e->label }} </td>
                    
                </tr>
               
                <tr>
                    <td colSpan="2" style="text-align: center;font-weight: bold;"> &nbsp;</td>
                </tr>
            </table>
            
            
        </div> -->
     @endif
</div>


