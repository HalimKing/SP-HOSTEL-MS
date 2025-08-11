<!-- Card DataTable -->
<!--     
<style>
    table>tbody>tr>td.control::before {
    position: absolute;
    box-sizing: content-box;
    border: 2px solid var(--bs-paper-bg);
    border-radius: 1rem;
    background-color: var(--bs-primary);
    block-size: .85rem;
    box-shadow: 0 0 3px var(--bs-gray-800);
    color: var(--bs-white);
    content: "+";
    font-family: "Courier New",Courier,monospace;
    font-weight: 500;
    inline-size: .85rem;
    inset-block-start: 50%;
    inset-inline-start: 50%;
    line-height: 1em;
    text-align: center;
    transform: translate(-22%, -51%);
}
</style> -->

<div class=" order-xxl-1 order-2">
      <div class="card overflow-hidden h-100">
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th class="text-truncate"># ID</th>
                <th class="text-truncate">Status</th>
                <th class="text-truncate">Client</th>
                <th class="text-truncate">Total</th>
                <th class="text-truncate">Balance</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="control" tabindex="0"></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-success rounded-circle">
                      <i class="icon-base ri ri-check-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/1.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Jordan Stevenson</a></h6>
                      <small class="text-truncate">Layne_Kuvalis@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$3428

                <input type="checkbox" class="form-check-input ms-2" aria-label="Select row"/>
                </td>
                <td><span class="badge bg-label-success rounded-pill fw-normal">Paid</span></td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4909</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-success rounded-circle">
                      <i class="icon-base ri ri-check-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/2.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Richard Payne</a></h6>
                      <small class="text-truncate">richard_payne@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$2872</td>
                <td class="text-heading">$883</td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4908</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-info rounded-circle">
                      <i class="icon-base ri ri-arrow-down-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/3.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Jennifer Summers</a></h6>
                      <small class="text-truncate">jennifer_summers@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$4077</td>
                <td><span class="badge bg-label-success rounded-pill fw-normal">Paid</span></td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4907</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-secondary rounded-circle">
                      <i class="icon-base ri ri-mail-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/4.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Mr. Justin Richardson</a></h6>
                      <small class="text-truncate">justin_richardson@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$2060</td>
                <td class="text-heading">$361</td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4906</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-warning rounded-circle">
                      <i class="icon-base ri ri-pie-chart-2-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Nicholas Tanner</a></h6>
                      <small class="text-truncate">nicholas_tanner@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$3128</td>
                <td><span class="badge bg-label-success rounded-pill fw-normal">Paid</span></td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4905</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-secondary rounded-circle">
                      <i class="icon-base ri ri-mail-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Crystal Mays</a></h6>
                      <small class="text-truncate">crystal_mays@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$2032</td>
                <td><span class="badge bg-label-success rounded-pill fw-normal">Paid</span></td>
              </tr>
              <tr>
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4904</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-success rounded-circle">
                      <i class="icon-base ri ri-check-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Mary Garcia</a></h6>
                      <small class="text-truncate">mary_garcia@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$2230</td>
                <td class="text-heading">-$253</td>
              </tr>
              <tr class="border-transparent">
                <td class="text-primary"><a href="./app-invoice-preview.njk">#4903</a></td>
                <td>
                  <div class="avatar avatar-sm">
                    <div class="avatar-initial bg-label-info rounded-circle">
                      <i class="icon-base ri ri-arrow-down-line icon-16px"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-3">
                      <img src="../../assets/img/avatars/8.png" alt="Avatar" class="rounded-circle" />
                    </div>
                    <div>
                      <h6 class="mb-0 text-truncate"><a href="pages-profile-user.njk" class="text-heading">Megan Roberts</a></h6>
                      <small class="text-truncate">megan_roberts@gmail.com</small>
                    </div>
                  </div>
                </td>
                <td class="text-truncate">$5612</td>
                <td><span class="badge bg-label-success rounded-pill fw-normal">Paid</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
</div>
    <!--/ Card DataTable -->