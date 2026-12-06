<?php

use yii\db\Migration;

/**
 * Class m200801_062916_seed_pb
 */
class m200801_062916_seed_pb extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $data = [
            '\backend\modules\pb\models\pb\Block' => '[{"id":"1","name":"test block","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTA6InRlc3QgYmxvY2siO30=","created_at":"1596217482","updated_at":"1596217482"},{"id":"2","name":"[Sticky footer] header","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTI1NzoiPGhlYWRlcj4NCiAgICAgIDwhLS0gRml4ZWQgbmF2YmFyIC0tPg0KICAgICAgPG5hdiBjbGFzcz0ibmF2YmFyIG5hdmJhci1leHBhbmQtbWQgbmF2YmFyLWRhcmsgZml4ZWQtdG9wIGJnLWRhcmsiPg0KICAgICAgICA8YSBjbGFzcz0ibmF2YmFyLWJyYW5kIiBocmVmPSIjIj5GaXhlZCBuYXZiYXI8L2E+DQogICAgICAgIDxidXR0b24gY2xhc3M9Im5hdmJhci10b2dnbGVyIiB0eXBlPSJidXR0b24iIGRhdGEtdG9nZ2xlPSJjb2xsYXBzZSIgZGF0YS10YXJnZXQ9IiNuYXZiYXJDb2xsYXBzZSIgYXJpYS1jb250cm9scz0ibmF2YmFyQ29sbGFwc2UiIGFyaWEtZXhwYW5kZWQ9ImZhbHNlIiBhcmlhLWxhYmVsPSJUb2dnbGUgbmF2aWdhdGlvbiI+DQogICAgICAgICAgPHNwYW4gY2xhc3M9Im5hdmJhci10b2dnbGVyLWljb24iPjwvc3Bhbj4NCiAgICAgICAgPC9idXR0b24+DQogICAgICAgIDxkaXYgY2xhc3M9ImNvbGxhcHNlIG5hdmJhci1jb2xsYXBzZSIgaWQ9Im5hdmJhckNvbGxhcHNlIj4NCiAgICAgICAgICA8dWwgY2xhc3M9Im5hdmJhci1uYXYgbXItYXV0byI+DQogICAgICAgICAgICA8bGkgY2xhc3M9Im5hdi1pdGVtIGFjdGl2ZSI+DQogICAgICAgICAgICAgIDxhIGNsYXNzPSJuYXYtbGluayIgaHJlZj0iIyI+SG9tZSA8c3BhbiBjbGFzcz0ic3Itb25seSI+KGN1cnJlbnQpPC9zcGFuPjwvYT4NCiAgICAgICAgICAgIDwvbGk+DQogICAgICAgICAgICA8bGkgY2xhc3M9Im5hdi1pdGVtIj4NCiAgICAgICAgICAgICAgPGEgY2xhc3M9Im5hdi1saW5rIiBocmVmPSIjIj5MaW5rPC9hPg0KICAgICAgICAgICAgPC9saT4NCiAgICAgICAgICAgIDxsaSBjbGFzcz0ibmF2LWl0ZW0iPg0KICAgICAgICAgICAgICA8YSBjbGFzcz0ibmF2LWxpbmsgZGlzYWJsZWQiIGhyZWY9IiMiPkRpc2FibGVkPC9hPg0KICAgICAgICAgICAgPC9saT4NCiAgICAgICAgICA8L3VsPg0KICAgICAgICAgIDxmb3JtIGNsYXNzPSJmb3JtLWlubGluZSBtdC0yIG10LW1kLTAiPg0KICAgICAgICAgICAgPGlucHV0IGNsYXNzPSJmb3JtLWNvbnRyb2wgbXItc20tMiIgdHlwZT0idGV4dCIgcGxhY2Vob2xkZXI9IlNlYXJjaCIgYXJpYS1sYWJlbD0iU2VhcmNoIj4NCiAgICAgICAgICAgIDxidXR0b24gY2xhc3M9ImJ0biBidG4tb3V0bGluZS1zdWNjZXNzIG15LTIgbXktc20tMCIgdHlwZT0ic3VibWl0Ij5TZWFyY2g8L2J1dHRvbj4NCiAgICAgICAgICA8L2Zvcm0+DQogICAgICAgIDwvZGl2Pg0KICAgICAgPC9uYXY+DQogICAgPC9oZWFkZXI+Ijt9","created_at":"1596219273","updated_at":"1596219273"},{"id":"3","name":"[Sticky footer] main","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6NDg0OiI8IS0tIEJlZ2luIHBhZ2UgY29udGVudCAtLT4NCiAgICA8bWFpbiByb2xlPSJtYWluIiBjbGFzcz0iY29udGFpbmVyIj4NCiAgICAgIDxoMSBjbGFzcz0ibXQtNSI+U3RpY2t5IGZvb3RlciB3aXRoIGZpeGVkIG5hdmJhcjwvaDE+DQogICAgICA8cCBjbGFzcz0ibGVhZCI+UGluIGEgZml4ZWQtaGVpZ2h0IGZvb3RlciB0byB0aGUgYm90dG9tIG9mIHRoZSB2aWV3cG9ydCBpbiBkZXNrdG9wIGJyb3dzZXJzIHdpdGggdGhpcyBjdXN0b20gSFRNTCBhbmQgQ1NTLiBBIGZpeGVkIG5hdmJhciBoYXMgYmVlbiBhZGRlZCB3aXRoIDxjb2RlPnBhZGRpbmctdG9wOiA2MHB4OzwvY29kZT4gb24gdGhlIDxjb2RlPmJvZHkgJmd0OyAuY29udGFpbmVyPC9jb2RlPi48L3A+DQogICAgICA8cD5CYWNrIHRvIDxhIGhyZWY9Ii4uL3N0aWNreS1mb290ZXIvIj50aGUgZGVmYXVsdCBzdGlja3kgZm9vdGVyPC9hPiBtaW51cyB0aGUgbmF2YmFyLjwvcD4NCiAgICA8L21haW4+Ijt9","created_at":"1596271209","updated_at":"1596271209"},{"id":"4","name":"[Sticky footer] footer","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTU4OiI8Zm9vdGVyIGNsYXNzPSJmb290ZXIiPg0KICAgICAgPGRpdiBjbGFzcz0iY29udGFpbmVyIj4NCiAgICAgICAgPHNwYW4gY2xhc3M9InRleHQtbXV0ZWQiPlBsYWNlIHN0aWNreSBmb290ZXIgY29udGVudCBoZXJlLjwvc3Bhbj4NCiAgICAgIDwvZGl2Pg0KICAgIDwvZm9vdGVyPiI7fQ==","created_at":"1596271234","updated_at":"1596271234"}]',
            '\backend\modules\pb\models\pb\DynamicPage' => '[{"id":"1","name":"Test page","title":"Test page","description":"Test page","keywords":"Test page","parent":"0","layout":"defaults","slug":"defaults-home","lang":"1","guid":"5f24592028c9f","status":"1","allow_index":"1","allow_follow":"1","cache_value":"-1","display_type":"main","display_app":"all","created_at":"1596217632","updated_at":"1596218873"},{"id":"2","name":"bhd","title":"bhd","description":"bhd","keywords":"bhd","parent":"0","layout":"defaults","slug":"bhd-home","lang":"1","guid":"5f245f915c7e3","status":"1","allow_index":"1","allow_follow":"1","cache_value":"-1","display_type":"main","display_app":"all","created_at":"1596219281","updated_at":"1596271238"}]',
            '\backend\modules\pb\models\pb\DynamicPageBlock' => '[{"page_id":"1","block_id":"1","block_order":"1","region":"0","status":"1","created_at":"1596218873","updated_at":"1596218873"},{"page_id":"2","block_id":"2","block_order":"1","region":"1","status":"1","created_at":"1596271238","updated_at":"1596271238"},{"page_id":"2","block_id":"3","block_order":"1","region":"2","status":"1","created_at":"1596271238","updated_at":"1596271238"},{"page_id":"2","block_id":"4","block_order":"1","region":"4","status":"1","created_at":"1596271238","updated_at":"1596271238"}]'
        ];
        $data_map = [
            '\backend\modules\pb\models\pb\Block' => 'block',
            '\backend\modules\pb\models\pb\DynamicPage' => 'dynamic_page',
            '\backend\modules\pb\models\pb\DynamicPageBlock' => 'dynamic_page_block'
        ];
        $index = 1;
        foreach($data as $model => $json){
            $array_data = json_decode($json , true);
            foreach($array_data  as $array){
                if($index !=3){
                    $obj = $model::findOne($array['id']);
                }else{
                    $obj = $model::find()->where(['page_id' => $array['page_id'] , 'block_id' => $array['block_id']])->one();
                }
                if(!$obj){
                    $this->insert('{{%'.$data_map[$model].'}}', $array);
                }
            }
            $index++;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200801_062916_seed_pb cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200801_062916_seed_pb cannot be reverted.\n";

        return false;
    }
    */
}
