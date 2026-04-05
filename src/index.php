<?php require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM assets ORDER BY id DESC");
$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>IT Asset Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
  <h1 class="text-2xl font-bold mb-6">ระบบจัดการทรัพย์สิน IT</h1>

  <!-- ฟอร์มเพิ่มข้อมูล -->
  <form id="addForm" class="bg-white p-4 rounded shadow mb-6 flex gap-3 flex-wrap">
    <input name="asset_code" placeholder="รหัสทรัพย์สิน" required
      class="border p-2 rounded w-48">
    <input name="asset_name" placeholder="ชื่ออุปกรณ์" required
      class="border p-2 rounded w-64">
    <input name="department" placeholder="แผนก" required
      class="border p-2 rounded w-48">
    <button type="submit"
      class="bg-blue-600 text-white px-4 py-2 rounded">เพิ่มข้อมูล</button>
  </form>

  <!-- ตารางข้อมูล -->
  <table class="w-full bg-white rounded shadow">
    <thead class="bg-blue-600 text-white">
      <tr>
        <th class="p-3">#</th>
        <th class="p-3">รหัสทรัพย์สิน</th>
        <th class="p-3">ชื่ออุปกรณ์</th>
        <th class="p-3">แผนก</th>
        <th class="p-3">วันที่ขึ้นทะเบียน</th>
        <th class="p-3">จัดการ</th>
      </tr>
    </thead>
    <tbody id="assetTable">
      <?php foreach ($assets as $i => $a): ?>
      <tr class="border-b text-center" id="row-<?= $a['id'] ?>">
        <td class="p-3"><?= $i+1 ?></td>
        <td class="p-3"><?= htmlspecialchars($a['asset_code']) ?></td>
        <td class="p-3"><?= htmlspecialchars($a['asset_name']) ?></td>
        <td class="p-3"><?= htmlspecialchars($a['department']) ?></td>
        <td class="p-3"><?= $a['registered_at'] ?></td>
        <td class="p-3 flex gap-2 justify-center">
          <button onclick="editRow(<?= $a['id'] ?>, '<?= $a['asset_code'] ?>',
            '<?= $a['asset_name'] ?>', '<?= $a['department'] ?>')"
            class="bg-yellow-400 px-3 py-1 rounded">แก้ไข</button>
          <button onclick="deleteRow(<?= $a['id'] ?>)"
            class="bg-red-500 text-white px-3 py-1 rounded">ลบ</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<script>
// เพิ่มข้อมูล
document.getElementById('addForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const data = new FormData(this);
  data.append('action', 'insert');
  const res = await fetch('action/asset_action.php', {method:'POST', body: data});
  const json = await res.json();
  if (json.success) { location.reload(); }
});

// ลบข้อมูล
async function deleteRow(id) {
  if (!confirm('ยืนยันการลบ?')) return;
  const data = new FormData();
  data.append('action', 'delete');
  data.append('id', id);
  const res = await fetch('action/asset_action.php', {method:'POST', body: data});
  const json = await res.json();
  if (json.success) { document.getElementById('row-'+id).remove(); }
}

// แก้ไขข้อมูล
function editRow(id, code, name, dept) {
  const newCode = prompt('รหัสทรัพย์สิน:', code);
  if (!newCode) return;
  const newName = prompt('ชื่ออุปกรณ์:', name);
  if (!newName) return;
  const newDept = prompt('แผนก:', dept);
  if (!newDept) return;

  const data = new FormData();
  data.append('action', 'update');
  data.append('id', id);
  data.append('asset_code', newCode);
  data.append('asset_name', newName);
  data.append('department', newDept);

  fetch('action/asset_action.php', {method:'POST', body: data})
    .then(r => r.json())
    .then(json => { if (json.success) location.reload(); });
}
</script>
</body>
</html>