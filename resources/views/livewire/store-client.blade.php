<div>
    <a href="" class="nav-link" data-toggle="modal" data-target="#modal-xl">
      <i class="fa fa-plus nav-icon"></i>
      <p>Add New Subscriber</p>
    </a>
  
    <div wire:ignore.self class="modal fade" id="modal-xl">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Client Registration Form</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form wire:submit.prevent="saveClientNow">
            {{-- @csrf --}}
            <div class="modal-body">
              <p>First Let's Register this Suscriber&hellip;</p>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="name">Last Name<span style="color: red">*</span></label>
                    <input type="text" wire:model="name" value="{{old('name')}}" class="form-control" id="name" autocomplete="off">
                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide last name .</small>
                  </div>
                  <div class="form-group">
                    <label for="prenom">First Name<span style="color: red">*</span></label>
                    <input type="text" wire:model="prenom" value="{{old('prenom')}}" class="form-control" id="prenom" autocomplete="off">
                    @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide first name .</small>
                  </div>
                  <!-- /.form-group -->
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="decoder_number">Decoder Number<span style="color: red">*</span></label>
                    <input type="text" wire:model="decoder_number" value="{{old('decoder_number')}}" class="form-control"
                      id="decoder_number" autocomplete="off">
                    @error('decoder_number') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide Decoder Number .</small>
                  </div>
                  <!-- /.form-group -->
                
                  <!-- /.col -->
                  <div class="form-group">
                    <label for="mobile1">Telephone1<span style="color: red">*</span></label>
                    <input type="text" wire:model="mobile1" value="{{old('mobile1')}}" class="form-control" id="mobile1" placeholder="" autocomplete="off">
                    @error('mobile1') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide Telephone .</small>
                  </div>
                  <!-- /.form-group -->
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="mobile2">Telephone2<span
                        style="color: red">*</span></label>
                    <input type="text" wire:model="mobile2" value="{{old('mobile2')}}"
                      class="form-control" id="mobile2" placeholder="eg:+2332425260" autocomplete="off">
                    @error('mobile2') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide Number .</small>
                  </div>
                  <!-- /.form-group -->
                </div>
                <!-- /.col -->
  
                {{-- <div class="col-md-6"> --}}
                  <!-- /.form-group -->
                  {{-- <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" wire:model="country" value="{{old('country')}}" class="form-control" id="country"
                      placeholder="" autocomplete="off">
                  </div> --}}
                  <!-- /.form-group -->
                {{-- </div> --}}
                <!-- /.col -->
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="address">Address<span style="color: red">*</span></label>
                    <input type="text" wire:model="address" value="{{old('address')}}" class="form-control" id="address"
                      placeholder="" autocomplete="off">
                    <small class="text-muted">Please enter a valide Address .</small>
                  </div>
                </div>

                
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="slug">Abonne Number<span style="color: red">*</span></label>
                    <input type="text" wire:model="slug" value="{{old('slug')}}" class="form-control"
                      id="slug" autocomplete="off">
                    @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide Decoder Number .</small>
                  </div>
                  <!-- /.form-group -->
                </div>
                <div class="col-md-6">
                  <!-- /.col -->
                  <div class="form-group">
                    <label for="account_manager">Acount Manager<span style="color: red">*</span></label>
                    <input type="text" wire:model="account_manager" value="{{old('account_manager')}}"
                      class="form-control" id="account_manager" placeholder="" autocomplete="off">
                     @error('account_manager') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Please enter a valide Account Name .</small>
                  </div>
                  <!-- /.form-group -->
                </div>
                  <!-- /.form-group -->
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="name">Email</label>
                    <input type="email" wire:model="email" value="{{old('email')}}" class="form-control" id="email"
                      placeholder="" autocomplete="off">
                    {{-- @error('email') <span class="error">{{ $email }}</span> @enderror --}}
                    <small class="text-muted">Please enter a valide Email .</small>
                  </div>
                  {{-- <div class="form-group">
                    <label for="nationality">Nationality<span style="color: red">*</span></label>
                    <input type="text" wire:model="nationality" value="{{old('nationality')}}" class="form-control"
                      id="nationality" placeholder="" autocomplete="off">
                    @error('nationality') <span class="text-danger">{{ $message }}</span> @enderror
                  </div> --}}
                  <!-- /.form-group -->
                </div>
                <!-- /.col -->
  
              </div>
              <!-- /.row -->
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Continue to save now</button>
            </div>
          </form>
        </div>
        <!-- /.modal-content -->
      </div>
    </div>
    <!-- /.modal-dialog -->
  </div>