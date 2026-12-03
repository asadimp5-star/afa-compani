<div>
    <button wire:click="add" class="btn btn-info">افزودن به سبد خرید</button>

    @if($added)
    <div class="alert alert-success mt-2 text-center">
        <h4>به سبد خرید افزوده شد</h4>
    </div>
    @endif
</div>
