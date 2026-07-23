<?php
$adminTitle = "Enquiries & Orders";
$activeTab = "enquiries";
require_once __DIR__ . '/header.php';

$enquiries = isset($dbData['enquiries']) ? $dbData['enquiries'] : [];
$notice = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (verifyCsrfToken($token)) {
        if ($_POST['action'] === 'update_status') {
            $enqId = $_POST['enquiry_id'];
            $newStatus = sanitize($_POST['status']);
            foreach ($enquiries as &$e) {
                if ($e['id'] === $enqId) {
                    $e['status'] = $newStatus;
                }
            }
            $dbData['enquiries'] = $enquiries;
            saveDbData($dbData);
            $notice = "Enquiry status updated.";
        }
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  
  <?php if ($notice): ?>
    <div class="mb-6 p-4 bg-emerald-950/60 border border-emerald-500 text-xs text-emerald-300 rounded-xs">
      <?php echo sanitize($notice); ?>
    </div>
  <?php endif; ?>

  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="font-serif-luxury text-3xl text-[#F7F5F0]">Client Enquiries & Orders</h1>
      <p class="text-xs text-[#A1A1AA]">Track web message logs and direct WhatsApp client requests.</p>
    </div>
    <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="btn-gold-outline text-xs">
      <i class="fa-brands fa-whatsapp mr-1"></i> Open WhatsApp Web
    </a>
  </div>

  <div class="bg-[#141416] border border-[#26262A] rounded-sm overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
      <thead>
        <tr class="bg-[#0D0D0E] border-b border-[#26262A] text-[#A1A1AA] uppercase tracking-wider text-[10px]">
          <th class="py-4 px-6">Client Name</th>
          <th class="py-4 px-6">Contact Phone</th>
          <th class="py-4 px-6">Category</th>
          <th class="py-4 px-6">Message / Request</th>
          <th class="py-4 px-6">Status</th>
          <th class="py-4 px-6">Date</th>
          <th class="py-4 px-6 text-right">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#26262A]">
        <?php foreach ($enquiries as $enq): ?>
          <tr class="hover:bg-[#0D0D0E]/50 transition-colors">
            <td class="py-4 px-6 font-medium text-[#F7F5F0]">
              <?php echo sanitize($enq['name']); ?>
            </td>
            <td class="py-4 px-6 text-[#D4AF37] font-mono">
              <?php echo sanitize($enq['phone']); ?>
            </td>
            <td class="py-4 px-6 uppercase text-[10px] text-[#A1A1AA]">
              <?php echo sanitize($enq['category']); ?>
            </td>
            <td class="py-4 px-6 text-[#F7F5F0] max-w-xs leading-relaxed">
              <?php echo sanitize($enq['message']); ?>
            </td>
            <td class="py-4 px-6">
              <span class="text-xs px-2.5 py-1 rounded-xs <?php echo (isset($enq['status']) && $enq['status'] === 'Replied') ? 'bg-emerald-900/40 text-emerald-400 border border-emerald-800/40' : 'bg-amber-900/40 text-amber-400 border border-amber-800/40'; ?>">
                <?php echo isset($enq['status']) ? sanitize($enq['status']) : 'New'; ?>
              </span>
            </td>
            <td class="py-4 px-6 text-[#A1A1AA] text-[10px]">
              <?php echo sanitize($enq['date']); ?>
            </td>
            <td class="py-4 px-6 text-right space-x-2">
              <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $enq['phone']); ?>?text=<?php echo urlencode('Hello ' . $enq['name'] . ', thank you for contacting AM Jewellery.'); ?>" 
                 target="_blank" class="btn-gold py-1 px-3 text-[10px]">
                <i class="fa-brands fa-whatsapp mr-1"></i> WhatsApp Reply
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
