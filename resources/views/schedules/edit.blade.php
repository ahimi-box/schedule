<div id="editModal" class="modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">編集</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editForm">
        <div class="modal-body">
          <input type="hidden" name="id" id="id" value="">
      
          <div class="row">
            <div class="col-sm">
              <label for="start" class="form-label">開始日時</label>
              <input type="datetime-local" class="form-control" name="start" id="start">   
            </div>
          
            <div class="col-sm">
              <label for="end" class="form-label">終了日時</label>
              <input type="datetime-local" class="form-control" name="end" id="end">
              
              {{-- <div class="danger"> --}}
              <div class="error"></div>
              {{-- </div>    --}}
              {{-- <div class="alert alert-danger"></div> --}}   
            </div>
          </div>
      
          <div class="mb-3">
            <label for="title" class="form-label">件名</label>
            <input type="text" class="form-control" name="title" id="title">   
          </div>
      
          <div class="mb-3">
            <label for="place" class="form-label">場所</label>
            <input type="text" class="form-control" name="place" id="place">   
          </div>
        
          <div class="mb-3">
            <label for="content" class="form-label">内容</label>
            <textarea name="content" class="form-control" id="content" rows="3"></textarea>
          </div>

          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="textColor" id="Radio1" value="white" checked>
            <label class="form-check-label" for="Radio1">
              文字色を白
            </label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="textColor" id="Radio2" value="black">
            <label class="form-check-label" for="Radio2">
              文字色を黒
            </label>
          </div>
          {{-- <div class="col-md-4">
            <label for="textColor" class="form-label">文字色</label>
            <select class="form-select" id="textColor" aria-label="textColor select">
              <option value="white">白</option>
              <option value="black">黒</option>
            </select>
          </div> --}}

          <div class="col-md-4">
            <label for="color" class="form-label">背景色</label>
            <select class="form-select" id="color" aria-label="color select">
              {{-- <option value="blue" selected>青</option> --}}
              <option value="blue">青</option>
              <option value="purple">紫</option>
              <option value="pink">ピンク</option>
              <option value="red">赤</option>
              <option value="orange">オレンジ</option>
              <option value="yellow">黄色</option>
              <option value="green">緑</option>
              <option value="gray">グレー</option>
            </select>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button id="updatebtm" class="btn btn-primary" type="submit">更新</button>

        </div>
      </form>
      <form id="destroyForm">
        {{-- @method('delete') --}}
        {{-- @csrf --}}
        <div class="modal-body">
          <input type="hidden" name="id" id="id" value="">
        </div>
        <div class="modal-footer">
          <button id="destroybtm" class="btn btn-danger" type="submit">削除</button>
        </div>
      </form>
    </div>
  </div>
</div>
