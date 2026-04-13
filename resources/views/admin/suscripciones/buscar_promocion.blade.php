
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for=""><b>PROMOCION :</b></label>
            <div class="input-group mb-1">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-sitemap"></i></span>
                </div>
                <input type="text" class="form-control" name="" value="{{ $promocion->nombre }}" readonly>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for=""><b>PLAN :</b></label>
            <div class="input-group mb-1">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-th-large"></i></span>
                </div>
                <input type="text" class="form-control" name="" value="{{ $promocion->tarifa->nombre }}" readonly>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for=""><b>PRECIO PROMOCION :</b></label>
            <div class="input-group mb-1">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                </div>
                <input type="text" class="form-control" name="" value="{{ $ajuste->divisa }} {{ $promocion->precio }}" readonly>
            </div>
        </div>
    </div>
</div>