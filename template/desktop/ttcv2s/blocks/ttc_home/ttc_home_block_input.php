<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use common\models\pageblock\Block;
use template\desktop\ttcv2s\blocks\ttc_home\Constants;
use yii\helpers\Html;
use yii\web\View;
use template\desktop\ttcv2s\assets\Ttcv2sLayoutAssets;
$vue_cdn = Ttcv2sLayoutAssets::register($this);
$html = Yii::getAlias('@template/desktop/ttcv2s/layouts/html');
?>
<div class="container" id="databinding">
    <div class="row">
        <div class="col-sm-3">
            <div class="hottopic row" name="div-block-content-">
                <div class="col-md-12">
                    <div class="text-center">
                        <label>Block hiển thị:</label>
                        <select class="btn-danger" name="Block[choice]" v-model="select_block">
                            <option disabled value="">Hãy chọn block</option>
                            <option v-for="(v,k) in list" :key="k">{{v}}</option>
                        </select>
                    </div>
                    <hr>
                    <div class="te">
                        <label>Number:</label>
                        <input type="number" name="Block[number]" v-model="number">
                        <div v-if="showNum">
                            <label>Feature:</label>
                            <input type="number" name="Block[number1]" v-model="number1">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-5">
            <h3>Preview</h3>
            <div class="alert alert-success">
                <strong>Block đã lưu! :</strong> {{selected}}
                <br>
                <strong>Default :</strong> {{number}} <strong>{{note}}</strong>
            </div>
            <div class="alert alert-info">
                <strong>Block hiện tại! :</strong> {{select_block}} {{path}}
            </div>
        </div>
        <div class="col-sm-4">
            <div id="review"></div>
        </div>
    </div>
</div>
<?php
$arrChose = json_encode(Constants::getChose());
$selected = json_encode($block_model->choice);
$blockid = json_encode($block_model->id);
$js = <<<JS
new Vue({
   el: '#databinding',
   data: {
       chose_block:'Block[choice]',
        list:[],  
        select_block:'',
        selected:'',
        current:'@template/desktop/ttcv2s/blocks/',
        path:'',
        number:0,
        number1:0,
        note:'',
        showNum:false
   },
   mounted(){
     this.list = $arrChose
     if($selected!=null){
         this.select_block=$selected
         this.selected = $selected
     }
   },
   methods: {
       setDetaulNumber(str){
          
           switch (str) {
               case 'Top Slider':
                   this.number = 15;
                   this.number1 =5;
                   this.note ='Tổng 15 tin, TopSlider 10, Featue 5'
                   this.showNum=true
                break;
                case 'Feature':
                   this.number = 15;
                   this.number1 =5;
                   this.note ='Tổng 15 tin, TopSlider 10, Featue 5'
                   this.showNum=true
                break;     
             default:
                 this.note =''
                 this.showNum=false
                 break;
           }
       }
   },
  watch:{
       select_block:function(val) {
          if(val!=undefined){
            let keys = Object.keys(this.list).find(key => this.list[key] === val);
            this.path=this.current +$blockid+'/views/'+keys
            this.setDetaulNumber(val)
          }
       }
  }
});
JS;
$this->registerJS($js, View::POS_END);

?>

