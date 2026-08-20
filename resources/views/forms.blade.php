<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Forms</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color: var(--gray-100); color: var(--text-default);">

    <!-- Top bar -->
    <div style="background-color: #fff; border-bottom: 1px solid var(--gray-200); padding: 16px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">
            <h1 class="dga-text-xl dga-w-semibold" style="color: var(--text-typography);">Forms & Components</h1>
            <div style="display: flex; gap: 8px;">
                <button class="btn-secondary btn-sm">Cancel</button>
                <button class="btn-primary btn-sm">Save Changes</button>
            </div>
        </div>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 24px;">

        <!-- Text Inputs -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Text Inputs</h2>
            </div>
            <div class="dga-card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">

                    <div class="form-group">
                        <label class="form-label">Default</label>
                        <input type="text" placeholder="Enter text here...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">With Value</label>
                        <input type="text" value="Hello World">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" placeholder="you@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" placeholder="+1 (555) 000-0000">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" placeholder="Enter password">
                    </div>

                    <div class="form-group">
                        <label class="form-label">URL</label>
                        <input type="url" placeholder="https://example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Search</label>
                        <input type="search" placeholder="Search...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Disabled</label>
                        <input type="text" value="Cannot edit this" disabled>
                    </div>

                    <div class="form-group">
                        <label class="form-label">With Hint</label>
                        <input type="text" placeholder="Enter username">
                        <p class="form-hint">Must be 3-20 characters, letters and numbers only.</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">With Error</label>
                        <input type="email" value="invalid-email" style="border-color: var(--danger-600);">
                        <p class="form-error">Please enter a valid email address.</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Number, Date & Time Inputs -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Number, Date & Time Inputs</h2>
            </div>
            <div class="dga-card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">

                    <div class="form-group">
                        <label class="form-label">Number</label>
                        <input type="number" placeholder="0" min="0" max="100">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Number with Step</label>
                        <input type="number" placeholder="0.00" step="0.01">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Time</label>
                        <input type="time">
                    </div>

                    <div class="form-group">
                        <label class="form-label">DateTime Local</label>
                        <input type="datetime-local">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Color Picker</label>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <input type="color" value="#1b8354">
                            <span class="dga-text-sm" style="color: var(--gray-500);">#1b8354</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date & Time Picker</label>
                        <div class="dtp" id="dtp">
                            <button type="button" class="dtp-trigger" id="dtp-trigger" aria-haspopup="dialog" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" /></svg>
                                <span class="dtp-value" id="dtp-value">Pick a date and time...</span>
                                <svg class="dtp-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            </button>
                            <div class="dtp-panel" id="dtp-panel" hidden>
                                <div class="dtp-body">
                                    <div class="dtp-calendar">
                                        <div class="dtp-cal-header">
                                            <button type="button" class="dtp-nav" id="dtp-prev" aria-label="Previous month">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                                            </button>
                                            <span class="dtp-month-year" id="dtp-month-year">August 2026</span>
                                            <button type="button" class="dtp-nav" id="dtp-next" aria-label="Next month">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                                            </button>
                                        </div>
                                        <div class="dtp-weekdays">
                                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                                        </div>
                                        <div class="dtp-days" id="dtp-days"></div>
                                    </div>
                                    <div class="dtp-time">
                                        <div class="dtp-time-title">Time</div>
                                        <div class="dtp-time-cols">
                                            <div class="dtp-time-col" id="dtp-hours"></div>
                                            <div class="dtp-time-col" id="dtp-minutes"></div>
                                        </div>
                                        <div class="dtp-ampm" id="dtp-ampm">
                                            <button type="button" class="dtp-ampm-btn" data-ampm="AM">AM</button>
                                            <button type="button" class="dtp-ampm-btn" data-ampm="PM">PM</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="dtp-footer">
                                    <button type="button" class="btn-secondary btn-sm" id="dtp-clear">Clear</button>
                                    <button type="button" class="btn-primary btn-sm" id="dtp-confirm">Confirm</button>
                                </div>
                            </div>
                        </div>
                        <p class="form-hint">Custom dropdown picker — choose a date from the calendar and set the time.</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Textarea & Select -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Textarea & Select</h2>
            </div>
            <div class="dga-card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">

                    <div class="form-group">
                        <label class="form-label">Textarea</label>
                        <textarea rows="4" placeholder="Write your message here..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Select</label>
                        <select>
                            <option value="" disabled selected>Select an option</option>
                            <option value="1">Option 1</option>
                            <option value="2">Option 2</option>
                            <option value="3">Option 3</option>
                            <option value="4">Option 4</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Select with Groups</label>
                        <select>
                            <option value="" disabled selected>Choose a fruit</option>
                            <optgroup label="Citrus">
                                <option>Orange</option>
                                <option>Lemon</option>
                                <option>Lime</option>
                            </optgroup>
                            <optgroup label="Berries">
                                <option>Strawberry</option>
                                <option>Blueberry</option>
                                <option>Raspberry</option>
                            </optgroup>
                            <optgroup label="Tropical">
                                <option>Mango</option>
                                <option>Pineapple</option>
                                <option>Papaya</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Multiple Select</label>
                        <select multiple style="height: 120px; padding: 6px 12px;">
                            <option>JavaScript</option>
                            <option>Python</option>
                            <option>PHP</option>
                            <option>Ruby</option>
                            <option>Go</option>
                            <option>Rust</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Dropdown Multi-Select</label>
                        <div class="dms" id="dms">
                            <button type="button" class="dms-trigger" id="dms-trigger" aria-haspopup="listbox" aria-expanded="false">
                                <span class="dms-value" id="dms-value">Select tags...</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            </button>
                            <div class="dms-menu" id="dms-menu" hidden>
                                <label class="dms-option"><input type="checkbox" value="Design"> Design</label>
                                <label class="dms-option"><input type="checkbox" value="Development"> Development</label>
                                <label class="dms-option"><input type="checkbox" value="Marketing"> Marketing</label>
                                <label class="dms-option"><input type="checkbox" value="Sales"> Sales</label>
                                <label class="dms-option"><input type="checkbox" value="Support"> Support</label>
                                <label class="dms-option"><input type="checkbox" value="Finance"> Finance</label>
                            </div>
                        </div>
                        <div class="dms-chips" id="dms-chips"></div>
                        <p class="form-hint">Select one or more tags. Selected tags appear as chips below.</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Searchable Select</label>
                        <div class="ss" id="ss">
                            <button type="button" class="ss-trigger" id="ss-trigger" aria-haspopup="listbox" aria-expanded="false">
                                <span class="ss-value" id="ss-value">Select a country...</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            </button>
                            <div class="ss-panel" id="ss-panel" hidden>
                                <div class="ss-search">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                                    <input type="search" id="ss-search-input" placeholder="Search countries..." autocomplete="off">
                                </div>
                                <div class="ss-options" id="ss-options" role="listbox"></div>
                            </div>
                        </div>
                        <p class="form-hint">Type to filter the list. Click an option to select it.</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Checkboxes, Radios & Toggles -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Checkboxes, Radios & Toggles</h2>
            </div>
            <div class="dga-card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px;">

                    <!-- Checkboxes -->
                    <div class="form-group">
                        <label class="form-label">Checkboxes</label>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="checkbox" checked> Option A
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="checkbox"> Option B
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="checkbox" checked> Option C
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="checkbox"> Option D
                            </label>
                        </div>
                    </div>

                    <!-- Radio Buttons -->
                    <div class="form-group">
                        <label class="form-label">Radio Buttons</label>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="radio" name="radio-demo" checked> Small
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="radio" name="radio-demo"> Medium
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="radio" name="radio-demo"> Large
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <input type="radio" name="radio-demo" disabled> Extra Large (disabled)
                            </label>
                        </div>
                    </div>

                    <!-- Toggle Switches -->
                    <div class="form-group">
                        <label class="form-label">Toggle Switches</label>
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <span class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></span>
                                Notifications
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <span class="toggle"><input type="checkbox"><span class="toggle-slider"></span></span>
                                Marketing emails
                            </label>
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                                <span class="toggle"><input type="checkbox" checked><span class="toggle-slider"></span></span>
                                Two-factor auth
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- File Upload & Range Slider -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">File Upload & Range Slider</h2>
            </div>
            <div class="dga-card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">

                    <div class="form-group">
                        <label class="form-label">File Upload</label>
                        <label class="dga-upload">
                            <input type="file" hidden>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" /></svg>
                            <span><strong>Click to upload</strong></span>
                            <span class="dga-upload-hint">or drag and drop</span>
                        </label>
                        <p class="form-hint">Max file size: 5MB. Accepted: jpg, png, pdf</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Multiple Files</label>
                        <label class="dga-upload">
                            <input type="file" multiple hidden>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" /></svg>
                            <span><strong>Upload multiple files</strong></span>
                            <span class="dga-upload-hint">jpg, png, pdf, doc — up to 5 files</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Range Slider: <strong style="color: var(--primary-600);">50</strong></label>
                        <input type="range" min="0" max="100" value="50">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Range (Steps): <strong style="color: var(--primary-600);">25</strong></label>
                        <input type="range" min="0" max="100" value="25" step="25">
                    </div>

                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Buttons</h2>
            </div>
            <div class="dga-card-body">

                <!-- Button Colors -->
                <div class="form-group">
                    <label class="form-label">Button Colors</label>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                        <button class="btn-default">Default</button>
                        <button class="btn-primary">Primary</button>
                        <button class="btn-secondary">Secondary</button>
                        <button class="btn-danger">Danger</button>
                        <button class="btn-success">Success</button>
                        <button class="btn-warning">Warning</button>
                    </div>
                </div>

                <hr class="dga-divider">

                <!-- Button Sizes -->
                <div class="form-group">
                    <label class="form-label">Button Sizes</label>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                        <button class="btn-primary btn-sm">Small</button>
                        <button class="btn-primary">Default</button>
                        <button class="btn-primary btn-lg">Large</button>
                    </div>
                </div>

                <hr class="dga-divider">

                <!-- Button Variants -->
                <div class="form-group">
                    <label class="form-label">Button Variants</label>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                        <button class="btn-primary" disabled style="opacity: 0.5; cursor: not-allowed;">Disabled</button>
                        <a href="#" class="btn-primary" style="text-decoration: none;">Link Button</a>
                        <button class="btn-primary" style="border-radius: 9999px;">Pill Button</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Badges & Alerts -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Badges & Alerts</h2>
            </div>
            <div class="dga-card-body">

                <!-- Badges -->
                <div class="form-group">
                    <label class="form-label">Badges</label>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                        <span class="badge badge-primary">Primary</span>
                        <span class="badge badge-success">Success</span>
                        <span class="badge badge-warning">Warning</span>
                        <span class="badge badge-danger">Danger</span>
                        <span class="badge badge-info">Info</span>
                    </div>
                </div>

                <hr class="dga-divider">

                <!-- Alerts -->
                <div class="form-group">
                    <label class="form-label">Alerts</label>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <div class="dga-alert dga-alert-success">This is a success alert — check it out!</div>
                        <div class="dga-alert dga-alert-danger">This is a danger alert — something went wrong!</div>
                        <div class="dga-alert dga-alert-warning">This is a warning alert — be careful!</div>
                        <div class="dga-alert dga-alert-info">This is an info alert — here's some useful info.</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Avatars & Tabs -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Avatars & Tabs</h2>
            </div>
            <div class="dga-card-body">

                <!-- Avatars -->
                <div class="form-group">
                    <label class="form-label">Avatars</label>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <span class="avatar avatar-sm" style="background-color: var(--primary-600);">A</span>
                        <span class="avatar avatar-md" style="background-color: var(--info-600);">JD</span>
                        <span class="avatar avatar-lg" style="background-color: var(--lavender-600);">MK</span>
                        <span class="avatar avatar-md" style="background-color: var(--danger-600);">RS</span>
                        <span class="avatar avatar-md" style="background-color: var(--gold-600);">TW</span>
                    </div>
                </div>

                <hr class="dga-divider">

                <!-- Tabs -->
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 8px;">Tabs</label>
                    <div class="dga-tabs">
                        <button class="dga-tab active">General</button>
                        <button class="dga-tab">Security</button>
                        <button class="dga-tab">Notifications</button>
                        <button class="dga-tab">Integrations</button>
                    </div>
                    <div style="padding: 16px 0;">
                        <p class="dga-text-sm" style="color: var(--gray-500);">Tab content goes here. This is the active tab panel.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Users Table -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header" style="flex-wrap: wrap; gap: 12px;">
                <div style="flex: 1; min-width: 200px;">
                    <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Users</h2>
                    <p class="dga-text-sm" style="color: var(--gray-500); margin-top: 2px;">Manage your team members and their access.</p>
                </div>
                <div class="dga-advanced-search" id="users-filter" style="flex: 1; min-width: 300px; max-width: 600px;">
                    <div class="dga-search-trigger">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        <div class="dga-filter-chips" id="active-filter-chips"></div>
                        <input id="users-search" type="text" placeholder="Search or type filter..." autocomplete="off">
                    </div>
                    <div class="dga-search-panel" id="users-filter-panel" hidden>
                        <div class="dga-search-panel-header">
                            <span class="dga-text-sm dga-w-semibold">Filters</span>
                        </div>
                        <div class="dga-search-panel-body">
                            <div class="form-group">
                                <label class="form-label">Name</label>
                                <input id="users-name" type="text" placeholder="Search by name...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input id="users-email" type="text" placeholder="Search by email...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <select id="users-role" class="filter-select">
                                    <option value="" selected>All roles</option>
                                    <option>Admin</option>
                                    <option>Editor</option>
                                    <option>Viewer</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select id="users-status" class="filter-select">
                                    <option value="" selected>All statuses</option>
                                    <option>Active</option>
                                    <option>Pending</option>
                                    <option>Suspended</option>
                                </select>
                            </div>
                        </div>
                        <div class="dga-search-panel-footer">
                            <button type="button" class="dga-link-btn" id="reset-filters">Reset all</button>
                            <button type="button" class="btn-primary btn-sm" id="apply-filters">Apply filters</button>
                        </div>
                    </div>
                </div>
                <button class="btn-primary">Add User</button>
            </div>

            <!-- Bulk Actions Bar (shown when rows are selected) -->
            <div id="bulk-actions-bar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 20px; background-color: var(--primary-50); border-bottom: 1px solid var(--primary-200);">
                <span id="selected-count" class="dga-text-sm dga-w-medium" style="color: var(--primary-700);"></span>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <button type="button" class="btn-secondary btn-sm">Activate</button>
                    <button type="button" class="btn-secondary btn-sm">Suspend</button>
                    <button type="button" class="btn-danger btn-sm">Delete Selected</button>
                </div>
            </div>

            <div class="dga-card-body" style="padding: 0;">
                <table class="dga-table" id="users-table">
                    <thead>
                        <tr>
                            <th style="width: 32px;"><input type="checkbox" id="select-all" aria-label="Select all"></th>
                            <th data-sort="name" class="sortable">User <svg class="sort-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></th>
                            <th data-sort="email" class="sortable">Email <svg class="sort-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></th>
                            <th data-sort="role" class="sortable">Role <svg class="sort-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></th>
                            <th>Status</th>
                            <th>Last Active</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox" class="js-row-select" aria-label="Select John Doe"></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="avatar avatar-md" style="background-color: var(--primary-600);">JD</span>
                                    <span class="dga-w-medium" style="color: var(--gray-800);">John Doe</span>
                                </div>
                            </td>
                            <td>john@example.com</td>
                            <td><span class="badge badge-primary">Admin</span></td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td style="color: var(--gray-500);">2 min ago</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="icon-btn" title="Edit" aria-label="Edit John Doe">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete John Doe">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="js-row-select" aria-label="Select Jane Smith"></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="avatar avatar-md" style="background-color: var(--info-600);">JS</span>
                                    <span class="dga-w-medium" style="color: var(--gray-800);">Jane Smith</span>
                                </div>
                            </td>
                            <td>jane@example.com</td>
                            <td><span class="badge badge-info">Editor</span></td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td style="color: var(--gray-500);">25 min ago</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="icon-btn" title="Edit" aria-label="Edit Jane Smith">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete Jane Smith">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="js-row-select" aria-label="Select Bob Johnson"></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="avatar avatar-md" style="background-color: var(--lavender-600);">BJ</span>
                                    <span class="dga-w-medium" style="color: var(--gray-800);">Bob Johnson</span>
                                </div>
                            </td>
                            <td>bob@example.com</td>
                            <td><span class="badge badge-warning">Viewer</span></td>
                            <td><span class="badge badge-warning">Pending</span></td>
                            <td style="color: var(--gray-500);">1 hour ago</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="icon-btn" title="Edit" aria-label="Edit Bob Johnson">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete Bob Johnson">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="js-row-select" aria-label="Select Alice Brown"></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="avatar avatar-md" style="background-color: var(--danger-600);">AB</span>
                                    <span class="dga-w-medium" style="color: var(--gray-800);">Alice Brown</span>
                                </div>
                            </td>
                            <td>alice@example.com</td>
                            <td><span class="badge badge-info">Editor</span></td>
                            <td><span class="badge badge-danger">Suspended</span></td>
                            <td style="color: var(--gray-500);">3 days ago</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="icon-btn" title="Edit" aria-label="Edit Alice Brown">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete Alice Brown">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="js-row-select" aria-label="Select Tom Wilson"></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="avatar avatar-md" style="background-color: var(--gold-600);">TW</span>
                                    <span class="dga-w-medium" style="color: var(--gray-800);">Tom Wilson</span>
                                </div>
                            </td>
                            <td>tom@example.com</td>
                            <td><span class="badge badge-primary">Admin</span></td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td style="color: var(--gray-500);">2 days ago</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="icon-btn" title="Edit" aria-label="Edit Tom Wilson">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" class="icon-btn icon-btn-danger" title="Delete" aria-label="Delete Tom Wilson">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="dga-card-footer" style="display: flex; justify-content: space-between; align-items: center;">
                <span id="results-count" class="dga-text-sm" style="color: var(--gray-500);">Showing 1-5 of 24 users</span>
                <div style="display: flex; gap: 8px;">
                    <button class="btn-secondary btn-sm" disabled>Previous</button>
                    <button class="btn-primary btn-sm">1</button>
                    <button class="btn-secondary btn-sm">2</button>
                    <button class="btn-secondary btn-sm">3</button>
                    <button class="btn-secondary btn-sm">4</button>
                    <button class="btn-secondary btn-sm">Next</button>
                </div>
            </div>
        </div>

        <!-- Complete Form Example -->
        <div class="dga-card" style="margin-bottom: 24px;">
            <div class="dga-card-header">
                <h2 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Complete Form Example</h2>
            </div>
            <div class="dga-card-body">
                <form>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">

                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" placeholder="John">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" placeholder="Doe">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" placeholder="john@example.com">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" placeholder="+1 (555) 000-0000">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <select>
                                <option value="" disabled selected>Select country</option>
                                <option>United States</option>
                                <option>United Kingdom</option>
                                <option>Canada</option>
                                <option>Germany</option>
                                <option>France</option>
                                <option>Japan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Date of Birth</label>
                            <input type="date">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Bio</label>
                            <textarea rows="3" placeholder="Tell us about yourself..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Budget ($)</label>
                            <input type="number" placeholder="0.00" step="0.01" min="0">
                        </div>

                    </div>

                    <hr class="dga-divider">

                    <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                            <input type="checkbox" checked> I agree to the Terms and Conditions
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.875rem; color: var(--gray-600);">
                            <input type="checkbox"> Subscribe to newsletter
                        </label>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Submit Form</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var table = document.getElementById('users-table');
            var selectAll = document.getElementById('select-all');
            var bulkBar = document.getElementById('bulk-actions-bar');
            var selectedCount = document.getElementById('selected-count');
            var rowCheckboxes = Array.from(table.querySelectorAll('tbody .js-row-select'));

            function updateSelection() {
                var checked = rowCheckboxes.filter(function (cb) { return cb.checked; });
                if (checked.length > 0) {
                    bulkBar.style.display = 'flex';
                    selectedCount.textContent = checked.length + ' selected';
                } else {
                    bulkBar.style.display = 'none';
                }
                selectAll.checked = checked.length === rowCheckboxes.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < rowCheckboxes.length;
            }

            selectAll.addEventListener('change', function () {
                rowCheckboxes.forEach(function (cb) { cb.checked = selectAll.checked; });
                updateSelection();
            });

            rowCheckboxes.forEach(function (cb) {
                cb.addEventListener('change', updateSelection);
            });

            // Table sorting
            var sortState = { key: null, dir: 'asc' };

            function getCellValue(tr, index) {
                var td = tr.children[index];
                if (!td) return '';
                // For the User column (index 1), get the name text
                if (index === 1) {
                    var nameEl = td.querySelector('.dga-w-medium');
                    return nameEl ? nameEl.textContent.trim().toLowerCase() : '';
                }
                // For badge columns, get the badge text
                var badge = td.querySelector('.badge');
                if (badge) return badge.textContent.trim().toLowerCase();
                return td.textContent.trim().toLowerCase();
            }

            function sortTable(colIndex, sortKey) {
                var tbody = table.querySelector('tbody');
                var rows = Array.from(tbody.querySelectorAll('tr'));
                var th = table.querySelector('th[data-sort="' + sortKey + '"]');

                // Toggle direction
                if (sortState.key === sortKey) {
                    sortState.dir = sortState.dir === 'asc' ? 'desc' : 'asc';
                } else {
                    sortState.key = sortKey;
                    sortState.dir = 'asc';
                }

                // Update header classes
                table.querySelectorAll('th.sortable').forEach(function (h) {
                    h.classList.remove('sort-asc', 'sort-desc');
                });
                th.classList.add(sortState.dir === 'asc' ? 'sort-asc' : 'sort-desc');

                rows.sort(function (a, b) {
                    var aVal = getCellValue(a, colIndex);
                    var bVal = getCellValue(b, colIndex);
                    var cmp = aVal.localeCompare(bVal);
                    return sortState.dir === 'asc' ? cmp : -cmp;
                });

                rows.forEach(function (tr) { tbody.appendChild(tr); });
            }

            table.querySelectorAll('th.sortable').forEach(function (th) {
                th.addEventListener('click', function () {
                    var sortKey = th.getAttribute('data-sort');
                    var colIndex = Array.from(th.parentNode.children).indexOf(th);
                    sortTable(colIndex, sortKey);
                });
            });

            // Advanced Search dropdown
            var filterWrap = document.getElementById('users-filter');
            var filterPanel = document.getElementById('users-filter-panel');
            var filterInput = document.getElementById('users-search');

            function openAdvancedSearch() {
                filterWrap.classList.add('open');
                filterPanel.hidden = false;
            }

            function closeAdvancedSearch() {
                filterWrap.classList.remove('open');
                filterPanel.hidden = true;
            }

            filterInput.addEventListener('focus', function () {
                openAdvancedSearch();
            });

            filterInput.addEventListener('input', function (e) {
                document.getElementById('users-name').value = e.target.value;
            });

            filterInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    document.getElementById('apply-filters').click();
                    filterInput.blur();
                }
            });

            document.addEventListener('click', function (e) {
                if (!filterWrap.contains(e.target)) closeAdvancedSearch();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeAdvancedSearch();
            });

            function renderFilterChips() {
                var chipsWrap = document.getElementById('active-filter-chips');
                chipsWrap.innerHTML = '';
                var defs = [
                    { id: 'users-name', label: 'Name', category: 'name' },
                    { id: 'users-email', label: 'Email', category: 'email' },
                    { id: 'users-role', label: 'Role', category: 'role' },
                    { id: 'users-status', label: 'Status', category: 'status' }
                ];
                defs.forEach(function (def) {
                    var el = document.getElementById(def.id);
                    var val = el.value.trim();
                    if (val === '') return;
                    var chip = document.createElement('span');
                    chip.className = 'dga-filter-chip';
                    chip.setAttribute('data-category', def.category);
                    chip.innerHTML = '<span class="dga-filter-chip-label">' + def.label + ':</span> ' + val;
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('aria-label', 'Remove ' + def.label + ' filter');
                    btn.innerHTML = '&times;';
                    btn.addEventListener('click', function () {
                        el.value = '';
                        document.getElementById('apply-filters').click();
                    });
                    chip.appendChild(btn);
                    chipsWrap.appendChild(chip);
                });
            }

            document.getElementById('apply-filters').addEventListener('click', function () {
                var name = document.getElementById('users-name').value.toLowerCase().trim();
                var email = document.getElementById('users-email').value.toLowerCase().trim();
                var role = document.getElementById('users-role').value.toLowerCase();
                var status = document.getElementById('users-status').value.toLowerCase();
                var rows = Array.from(table.querySelectorAll('tbody tr'));
                var visible = 0;

                rows.forEach(function (tr) {
                    var nameEl = tr.querySelector('td:nth-child(2) .dga-w-medium');
                    var rowName = nameEl ? nameEl.textContent.toLowerCase() : '';
                    var rowEmail = tr.cells[2].textContent.toLowerCase();
                    var rowRole = tr.querySelector('td:nth-child(4) .badge').textContent.toLowerCase();
                    var rowStatus = tr.querySelector('td:nth-child(5) .badge').textContent.toLowerCase();
                    var cb = tr.querySelector('.js-row-select');

                    var matches = true;
                    if (name !== '' && rowName.indexOf(name) === -1) { matches = false; }
                    if (email !== '' && rowEmail.indexOf(email) === -1) { matches = false; }
                    if (role !== '' && rowRole !== role) { matches = false; }
                    if (status !== '' && rowStatus !== status) { matches = false; }

                    if (matches) {
                        tr.style.display = '';
                        visible++;
                    } else {
                        tr.style.display = 'none';
                        cb.checked = false;
                    }
                });

                updateSelection();
                document.getElementById('results-count').textContent =
                    visible === 0 ? 'No users match your filters'
                        : 'Showing 1-' + visible + ' of ' + visible + ' matching users';

                closeAdvancedSearch();
                renderFilterChips();

                // Sync trigger input with name filter
                var nameVal = document.getElementById('users-name').value;
                filterInput.value = nameVal;
            });

            document.getElementById('reset-filters').addEventListener('click', function () {
                document.getElementById('users-name').value = '';
                document.getElementById('users-email').value = '';
                document.getElementById('users-role').value = '';
                document.getElementById('users-status').value = '';
                filterInput.value = '';
                rowCheckboxes.forEach(function (cb) { cb.checked = false; });
                Array.from(table.querySelectorAll('tbody tr')).forEach(function (tr) {
                    tr.style.display = '';
                });
                updateSelection();
                document.getElementById('results-count').textContent = 'Showing 1-5 of 24 users';
                renderFilterChips();
            });

            // Dropdown Multi-Select
            var dms = document.getElementById('dms');
            var dmsTrigger = document.getElementById('dms-trigger');
            var dmsMenu = document.getElementById('dms-menu');
            var dmsValue = document.getElementById('dms-value');
            var dmsChips = document.getElementById('dms-chips');
            var dmsOptions = Array.from(dmsMenu.querySelectorAll('input[type="checkbox"]'));

            dmsTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = dms.classList.toggle('open');
                dmsMenu.hidden = !open;
                dmsTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!dms.contains(e.target)) {
                    dms.classList.remove('open');
                    dmsMenu.hidden = true;
                    dmsTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            function renderDms() {
                var selected = dmsOptions.filter(function (cb) { return cb.checked; });
                if (selected.length === 0) {
                    dmsValue.textContent = 'Select tags...';
                    dmsValue.classList.remove('has-value');
                } else {
                    dmsValue.textContent = selected.length + ' selected';
                    dmsValue.classList.add('has-value');
                }
                dmsChips.innerHTML = '';
                selected.forEach(function (cb) {
                    var chip = document.createElement('span');
                    chip.className = 'dms-chip';
                    chip.textContent = cb.value;

                    var remove = document.createElement('button');
                    remove.type = 'button';
                    remove.setAttribute('aria-label', 'Remove ' + cb.value);
                    remove.textContent = '×';
                    remove.addEventListener('click', function () {
                        cb.checked = false;
                        renderDms();
                    });

                    chip.appendChild(remove);
                    dmsChips.appendChild(chip);
                });
            }

            dmsOptions.forEach(function (cb) {
                cb.addEventListener('change', renderDms);
            });

            // Date & Time Picker
            var dtp = document.getElementById('dtp');
            var dtpTrigger = document.getElementById('dtp-trigger');
            var dtpPanel = document.getElementById('dtp-panel');
            var dtpValue = document.getElementById('dtp-value');
            var dtpMonthYear = document.getElementById('dtp-month-year');
            var dtpDays = document.getElementById('dtp-days');
            var dtpHours = document.getElementById('dtp-hours');
            var dtpMinutes = document.getElementById('dtp-minutes');
            var dtpAmpmBtns = Array.from(document.querySelectorAll('.dtp-ampm-btn'));

            var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            var now = new Date();
            var viewYear = now.getFullYear();
            var viewMonth = now.getMonth();
            var selectedDate = null;
            var selectedHour = now.getHours() % 12 || 12;
            var selectedMinute = now.getMinutes();
            var selectedAmpm = now.getHours() >= 12 ? 'PM' : 'AM';

            function isSameDay(date, y, m, d) {
                return date.getFullYear() === y && date.getMonth() === m && date.getDate() === d;
            }

            function renderCalendar() {
                dtpMonthYear.textContent = MONTHS[viewMonth] + ' ' + viewYear;
                var firstWeekday = new Date(viewYear, viewMonth, 1).getDay();
                var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                var today = new Date();

                dtpDays.innerHTML = '';
                for (var i = 0; i < firstWeekday; i++) {
                    var empty = document.createElement('span');
                    empty.className = 'dtp-day empty';
                    dtpDays.appendChild(empty);
                }
                for (var d = 1; d <= daysInMonth; d++) {
                    var day = document.createElement('button');
                    day.type = 'button';
                    day.className = 'dtp-day';
                    day.textContent = d;
                    if (isSameDay(today, viewYear, viewMonth, d)) { day.classList.add('today'); }
                    if (selectedDate && isSameDay(selectedDate, viewYear, viewMonth, d)) { day.classList.add('selected'); }
                    day.addEventListener('click', function () {
                        var y = viewYear, m = viewMonth, d = parseInt(this.textContent, 10);
                        selectedDate = new Date(y, m, d);
                        renderCalendar();
                    });
                    dtpDays.appendChild(day);
                }
            }

            function renderTime() {
                dtpHours.innerHTML = '';
                for (var h = 1; h <= 12; h++) {
                    var opt = document.createElement('button');
                    opt.type = 'button';
                    opt.className = 'dtp-time-option' + (h === selectedHour ? ' active' : '');
                    opt.textContent = h;
                    opt.addEventListener('click', function () { selectedHour = parseInt(this.textContent, 10); renderTime(); });
                    dtpHours.appendChild(opt);
                }

                dtpMinutes.innerHTML = '';
                for (var m = 0; m < 60; m++) {
                    var opt2 = document.createElement('button');
                    opt2.type = 'button';
                    opt2.className = 'dtp-time-option' + (m === selectedMinute ? ' active' : '');
                    opt2.textContent = m < 10 ? '0' + m : m;
                    opt2.addEventListener('click', function () { selectedMinute = parseInt(this.textContent, 10); renderTime(); });
                    dtpMinutes.appendChild(opt2);
                }

                dtpAmpmBtns.forEach(function (btn) {
                    btn.classList.toggle('active', btn.dataset.ampm === selectedAmpm);
                });

                var hourIndex = selectedHour - 1;
                var minuteIndex = selectedMinute;
                if (dtpHours.children[hourIndex]) {
                    dtpHours.children[hourIndex].scrollIntoView({ block: 'nearest' });
                }
                if (dtpMinutes.children[minuteIndex]) {
                    dtpMinutes.children[minuteIndex].scrollIntoView({ block: 'nearest' });
                }
            }

            function formatSelected() {
                if (!selectedDate) { return null; }
                var hours24 = selectedAmpm === 'PM' && selectedHour !== 12 ? selectedHour + 12 : selectedHour;
                if (selectedAmpm === 'AM' && selectedHour === 12) { hours24 = 0; }
                var date = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate(), hours24, selectedMinute);
                var weekday = date.toLocaleString(undefined, { weekday: 'short' });
                var minute = selectedMinute < 10 ? '0' + selectedMinute : selectedMinute;
                return weekday + ', ' + MONTHS[date.getMonth()] + ' ' + date.getDate() + ', ' + date.getFullYear() + ' · ' + selectedHour + ':' + minute + ' ' + selectedAmpm;
            }

            dtpTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = dtp.classList.toggle('open');
                dtpPanel.hidden = !open;
                dtpTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) { renderCalendar(); renderTime(); }
            });

            document.addEventListener('click', function (e) {
                if (!dtp.contains(e.target)) {
                    dtp.classList.remove('open');
                    dtpPanel.hidden = true;
                    dtpTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            document.getElementById('dtp-prev').addEventListener('click', function () {
                viewMonth--;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                renderCalendar();
            });

            document.getElementById('dtp-next').addEventListener('click', function () {
                viewMonth++;
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                renderCalendar();
            });

            dtpAmpmBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectedAmpm = btn.dataset.ampm;
                    renderTime();
                });
            });

            document.getElementById('dtp-confirm').addEventListener('click', function () {
                var formatted = formatSelected();
                if (formatted) {
                    dtpValue.textContent = formatted;
                    dtpValue.classList.add('has-value');
                }
                dtp.classList.remove('open');
                dtpPanel.hidden = true;
                dtpTrigger.setAttribute('aria-expanded', 'false');
            });

            document.getElementById('dtp-clear').addEventListener('click', function () {
                selectedDate = null;
                dtpValue.textContent = 'Pick a date and time...';
                dtpValue.classList.remove('has-value');
                renderCalendar();
            });

            // Searchable Select
            var ss = document.getElementById('ss');
            var ssTrigger = document.getElementById('ss-trigger');
            var ssPanel = document.getElementById('ss-panel');
            var ssValue = document.getElementById('ss-value');
            var ssSearch = document.getElementById('ss-search-input');
            var ssOptions = document.getElementById('ss-options');
            var ssSelected = null;
            var ssItems = [
                'United States', 'United Kingdom', 'Canada', 'Germany', 'France',
                'Italy', 'Spain', 'Netherlands', 'Sweden', 'Norway',
                'Japan', 'South Korea', 'China', 'India', 'Australia',
                'Brazil', 'Mexico', 'Egypt', 'South Africa', 'United Arab Emirates'
            ];

            function renderSs(filter) {
                var query = (filter || '').toLowerCase().trim();
                ssOptions.innerHTML = '';
                var count = 0;

                ssItems.forEach(function (item) {
                    if (query !== '' && item.toLowerCase().indexOf(query) === -1) { return; }
                    count++;
                    var opt = document.createElement('button');
                    opt.type = 'button';
                    opt.className = 'ss-option' + (item === ssSelected ? ' active' : '');
                    opt.setAttribute('role', 'option');
                    opt.setAttribute('aria-selected', item === ssSelected ? 'true' : 'false');

                    var label = document.createElement('span');
                    label.textContent = item;
                    opt.appendChild(label);

                    if (item === ssSelected) {
                        var check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                        check.setAttribute('fill', 'none');
                        check.setAttribute('viewBox', '0 0 24 24');
                        check.setAttribute('stroke-width', '1.5');
                        check.setAttribute('stroke', 'currentColor');
                        var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                        path.setAttribute('stroke-linecap', 'round');
                        path.setAttribute('stroke-linejoin', 'round');
                        path.setAttribute('d', 'm4.5 12.75 6 6 9-13.5');
                        check.appendChild(path);
                        opt.appendChild(check);
                    }

                    opt.addEventListener('click', function () {
                        ssSelected = item;
                        ssValue.textContent = item;
                        ssValue.classList.add('has-value');
                        ss.classList.remove('open');
                        ssPanel.hidden = true;
                        ssTrigger.setAttribute('aria-expanded', 'false');
                        renderSs(ssSearch.value);
                    });

                    ssOptions.appendChild(opt);
                });

                if (count === 0) {
                    var none = document.createElement('div');
                    none.className = 'ss-empty';
                    none.textContent = 'No results found';
                    ssOptions.appendChild(none);
                }
            }

            ssTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = ss.classList.toggle('open');
                ssPanel.hidden = !open;
                ssTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    renderSs(ssSearch.value);
                    ssSearch.focus();
                }
            });

            ssSearch.addEventListener('input', function () {
                renderSs(ssSearch.value);
            });

            ssSearch.addEventListener('click', function (e) {
                e.stopPropagation();
            });

            document.addEventListener('click', function (e) {
                if (!ss.contains(e.target)) {
                    ss.classList.remove('open');
                    ssPanel.hidden = true;
                    ssTrigger.setAttribute('aria-expanded', 'false');
                }
            });

            renderSs('');
        });
    </script>
</body>
</html>
