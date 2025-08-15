  <!-- Users Display Section -->
  <div class="row d-none" id="winner-table">
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
          <h4 class="mb-0"><i class="bi bi-people me-2"></i>Subscribed Users</h4>
          <button id='winner' class="btn btn-sm btn-outline-warning d-none">Choose Winner</button>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 d-none" id="winner-table-body">
              <thead class="table-light">
                <tr>
                  <th scope="col" class="px-4">#</th>
                  <th scope="col">First Name</th>
                  <th scope="col">Last Name</th>
                  <th scope="col">Email</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $users = User::getWinner();
                if (empty($users)): ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                      <i class="bi bi-inbox display-6 d-block mb-2"></i>
                      <p class="mb-0">No users found. Add your first user above!</p>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($users as $index => $user): ?>
                    <tr>
                      <td class="px-4"><?php echo $index + 1; ?></td>
                      <td>
                        <span class="fw-medium"><?php echo htmlspecialchars($user['first_name']); ?></span>
                      </td>
                      <td>
                        <span class="fw-medium"><?php echo htmlspecialchars($user['last_name']); ?></span>
                      </td>
                      <td>
                        <span class="text-primary"><?php echo htmlspecialchars($user['email']); ?></span>
                      </td>

                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>