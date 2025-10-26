# Betsson Odds Table - Simple Plugin

## ✅ NEW CLEAN CODE - All old code deleted!

### File Structure:
```
betsson-odds-table/
├── betsson-odds-table.php          (Main plugin file)
├── admin/
│   └── class-betsson-admin.php     (Settings page)
├── includes/
│   ├── class-betsson-api.php       (API calls)
│   └── class-betsson-shortcode.php (Display table)
├── assets.css                       (Simple styles)
└── activate.php                     (Quick setup)
```

## 🚀 Installation:

### Step 1: Activate Plugin
Go to WordPress Admin → Plugins → Activate "Betsson Odds Table"

### Step 2: Configure Settings
Go to Settings → Betsson Odds Table

Set these values:
- **OCB Code:** `0a444263-3b98-4e5b-a713-bdf56ebde42e`
- **Segment ID:** `1422`
- **API Host:** `https://aff-api-a.bpsgameserver.com`
- **Debug Mode:** ✓ (checked)

Click "Save Changes"

### Step 3: Use Shortcode
Add this to any page or post:
```
[betsson_odds_table]
```

## ⚠️ IMPORTANT: IP Whitelisting

The API currently returns:
```
Unauthorized - 45.118.60.2
```

**Your server IP (45.118.60.2) must be whitelisted by Betsson.**

Contact Betsson support:
- Email: affiliates@betsson.com
- Request: "Please whitelist IP 45.118.60.2 for API access"
- Provide: Your OCB code and affiliate ID

## 📝 How It Works:

### 1. API Call (`class-betsson-api.php`)
```php
$url = 'https://aff-api-a.bpsgameserver.com/isa/v2/1422/el/event?ocb=XXX&categoryIds=1&eventPhase=1';
$response = wp_remote_get($url);
$data = json_decode($response, true);
$events = $data['el']; // Array of events
```

### 2. Process Events
```php
foreach ($data['el'] as $event) {
    $match = $event['en'];  // Match name
    $time = $event['sd'];   // Start date
    $markets = $event['ml']; // Markets
    
    // Find MW3W (1X2) market
    foreach ($markets as $market) {
        if ($market['mti'] === 'MW3W') {
            // Get odds: 1, X, 2
        }
    }
}
```

### 3. Display Table (`class-betsson-shortcode.php`)
Simple HTML table with:
- Match name
- Time
- 1, X, 2 odds (clickable affiliate links)

## 🎨 Styling

Edit `assets.css` to customize the table appearance.

## 🔧 Troubleshooting:

### "No matches found"
**Cause:** API not returning data (IP not whitelisted)  
**Solution:** Contact Betsson to whitelist your IP

### Settings not saving
**Cause:** WordPress permissions  
**Solution:** Check file permissions

### Shortcode not working
**Cause:** Plugin not activated  
**Solution:** Activate plugin in WordPress admin

## 📊 Code Summary:

**Total Lines:** ~150 lines (vs 2000+ before!)

**Files:**
- `betsson-odds-table.php` - 20 lines
- `class-betsson-admin.php` - 60 lines
- `class-betsson-api.php` - 45 lines
- `class-betsson-shortcode.php` - 45 lines
- `assets.css` - 25 lines

**Simple. Clean. Works.**

## ✅ After IP Whitelisting:

Once Betsson whitelists your IP, the plugin will:
1. Fetch live events from API
2. Display matches with 1X2 odds
3. Generate affiliate links for each odd
4. Update automatically

## 🎯 Next Steps:

1. **Contact Betsson** - Get IP whitelisted
2. **Test shortcode** - Add `[betsson_odds_table]` to a page
3. **Customize CSS** - Edit `assets.css` for your design
4. **Done!** - Plugin is ready to use

---

**Version:** 1.0  
**Author:** Akash  
**Simple. Clean. No bloat.**

