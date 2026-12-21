<div class="row">
    <div class="col-12">
        <form method="post" action="{{ route('updatewebinfo') }}" id="appinfoform" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="card border mb-4">
                <div class="card-header bg-light">
                    <h3 class="card-title mb-1">Company contact details</h3>
                    <p class="text-muted mb-0">These details are used on the website and in outgoing email signatures. Enter current, verified business information.</p>
                </div>
                <div class="card-body form-row">
                    <div class="form-group col-md-6">
                        <label for="site_address"><strong>Website address</strong></label>
                        <input id="site_address" type="url" placeholder="https://example.com" name="site_address" class="form-control" value="{{ old('site_address', $settings->site_address) }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contact_email"><strong>Public contact email</strong></label>
                        <input id="contact_email" type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings->contact_email) }}" placeholder="contact@example.com">
                        <small class="form-text text-muted">Used as the main contact address and for new claim notifications.</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="office_phone"><strong>Company telephone</strong></label>
                        <input id="office_phone" name="office_phone" class="form-control" type="tel" value="{{ old('office_phone', $settings->office_phone) }}" placeholder="e.g. +1 (800) 555-0100">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="office_address"><strong>Company postal address</strong></label>
                        <input id="office_address" name="office_address" class="form-control" type="text" value="{{ old('office_address', $settings->office_address) }}" placeholder="Street, city, postal code, country">
                    </div>
                </div>
            </div>

            <div class=" form-row">
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Website Name</h5>
                    <input type="text" name="site_name" class="form-control " value="{{ $settings->site_name }}"
                        required>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Website Title</h5>
                    <input type="text" name="site_title" class="form-control " value="{{ $settings->site_title }}"
                        required>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Website Keywords</h5>
                    <input type="text" name="keywords" class="form-control " value="{{ $settings->keywords }}"
                        required>
                </div>
                <div class="form-group col-md-12">
                    <h5 class="text-{{ $text }}">Website Description</h5>
                    <textarea name="description" class="form-control " rows="4">{{ $settings->description }}</textarea>
                </div>
            </div>

            <div class=" form-row">
                <div class="form-group col-md-12">
                    <h5 class="text-{{ $text }}">Announcement</h5>
                    <textarea name="update" class="form-control " rows="2">{{ $settings->newupdate }}</textarea>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Welcome messages for new registered users</h5>
                    <textarea name="welcome_message" class="form-control " rows="2">{{ $settings->welcome_message }}</textarea>
                    <small class="text-{{ $text }}">This message will be displayed to users whose registration
                        date is less than or equal to 3 days</small>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">WhatsApp number</h5>
                    <input name="whatsapp" class="form-control " type="text"
                        value="{{ $settings->whatsapp }}">
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Email Signature Name</h5>
                    <input name="email_signature_name" class="form-control" type="text"
                        value="{{ $settings->email_signature_name ?? '' }}" placeholder="e.g. Alex Morgan">
                    <small class="text-muted">Fallback for sender addresses without a profile. The three Capital Hedge Funds mailboxes use their database profile names.</small>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Default Email Signature Position</h5>
                    <input name="email_signature_position" class="form-control" type="text"
                        value="{{ $settings->email_signature_position ?? '' }}" placeholder="e.g. Client Relations Manager">
                    <small class="text-muted">Fallback for sender addresses without a profile. Edit each mailbox’s role in App Settings → Email sender profiles.</small>
                </div>
                 <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Tido  livechat id</h5>
                    <input name="tido" class="form-control " type="text"
                        value="{{ $settings->tido }}">
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Year strated</h5>
                    <input name="twak" class="form-control " type="text"
                        value="{{ $settings->twak }}" placeholder='Year site started'>
                </div>
               
                <!--<div class="form-group col-md-6">-->
                <!--    <h5 class="text-{{ $text }}">Personal Access Token</h5>-->
                <!--    <input name="merchant_key" class="form-control " type="text"-->
                <!--        value="{{ $settings->merchant_key }}">-->
                <!--</div>-->
                 <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Select User Default Theme</h5>
                    <select name="usertheme" class="form-control  select2">
                        <option>Theme Type</option>
                        <option disabled value="{{ $settings->usertheme }}">Current: {{ $settings->usertheme }}</option>
                            <option value="light">Light</option>
                             <option value="dark">Dark</option>
                        
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Timezone</h5>
                    <select name="timezone" class="form-control  select2">
                        <option>{{ $settings->timezone }}</option>
                        @foreach ($timezones as $list)
                            <option value="{{ $list }}">{{ $list }}</option>
                        @endforeach
                    </select>
                    <div class="mt-4">
                        <h5 class="text-{{ $text }}">Installation Type</h5>
                        <select name="install_type" class="form-control ">
                            <option>{{ $settings->install_type }}</option>
                            <option>Main-Domain</option>
                            <option>Sub-Domain</option>
                            <option>Sub-Folder</option>
                        </select>
                    </div>

                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Logo (Recommended size; max width, 200px and max height
                        100px.)</h5>
                    <small class="d-block text-muted mb-2">This logo appears in the header of outgoing HTML emails.</small>
                    <input name="logo" class="form-control " type="file">
                    <div class="text-center border p-2 mt-2 rounded-none">
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt=""
                            class="w-25 img-fluid">
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <h5 class="text-{{ $text }}">Favicon (Recommended size: max width, 32px and max
                        height 32px.)</h5>
                    <input name="favicon" class="form-control " type="file">
                    <div class="text-center border p-2 mt-2 rounded-none">
                        <img src="{{ asset('storage/' . $settings->favicon) }}" alt=""
                            class="w-25 img-fluid">
                    </div>
                </div>
            </div>
            <div class="mt-3 form-row">
                <div class="col-12">
                    <input type="submit" class="px-5 btn btn-primary btn-lg" value="Update">
                </div>

            </div>

        </form>
    </div>
</div>
