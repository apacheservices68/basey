<?php
/**
 * Created by PhpStorm.
 * User: thanhkhiet
 * Date: 05/04/2018
 * Time: 17:44
 */
?>

<div class="col-sm-12 col-md-6 row" id="resource_error">
    <div class="box box-solid" >
        <div class="box-body">
            <div class="media">
                <div class="media-body" style="height: 190px; background-color: #FF3333;">
                    <div class="" style="text-align: center">
                        <h3 style="color: #fff; padding-top: 40px;"><?= $error ?></h3>
                        <button class="btn btn-raised btn-warning" type="button" onclick="$('#resource_error').remove();"><?= t('backend', 'Delete') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
