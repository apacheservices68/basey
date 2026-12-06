<!-- Modal -->
<div class="modal fade" id="new-resource" tabindex="-1" role="dialog" aria-labelledby="new-resourceLabel" aria-hidden="true">
    <div class="modal-dialog dialog-iframe">
        <div class="modal-content content-iframe">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
<!--                <h4 class="modal-title" id="new-resourceLabel">Tài nguyên</h4>-->
            </div>
            <div class="modal-body body-iframe">
                <ul class="nav nav-tabs res-tabs" id="res-tabs">
                    <li class="nav-item"><a class="nav-link" href="#upload_tab" data-url="/rs/resource/create?layout=resource&embed=true">Tải lên</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#library_tab" data-url="/rs/resource/index?embed=true&mode=list&layout=resource&q=&q1=&type=all&date_from=&date_to=&by=anyone">Thư viện</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade" id="upload_tab">Upload Files</div>
                    <div class="tab-pane fade show active" id="library_tab">Media Library</div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group" role="group" aria-label="Basic example">
                    <button class="btn btn-secondary" data-bs-dismiss="modal" aria-hidden="true" onclick="actionResetBtn()">Đóng</button>
                    <button class="btn btn-success btn-insert-into-from-modal" data-insert="post-and-resource">Chèn</button>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>