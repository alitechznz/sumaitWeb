<footer class="bg-dark text-light mt-auto">
    <div class="container py-4">
      <div class="row g-3">
        <div class="col-md-6">
          <h5 class="fw-bold">Abdulrahman Al‑Sumait University</h5>
          <p class="mb-0">Chukwani, Zanzibar • P.O. Box 1933 • +255 (0)24 223 6586</p>
          <p class="mb-0"><a class="link-light" href="mailto:info@sumait.ac.tz">info@sumait.ac.tz</a></p>
        </div>
        <div class="col-md-3">
          <h6>Quick Links</h6>
          <ul class="list-unstyled">
            <li><a class="link-light" href="{{ route('page','tenders') }}">Tenders</a></li>
            <li><a class="link-light" href="{{ route('page','policies') }}">Policies</a></li>
            <li><a class="link-light" href="{{ route('pubs.index') }}">Publications</a></li>
            <li><a class="link-light" href="/sitemap.xml">Sitemap</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h6>Transparency</h6>
          <ul class="list-unstyled">
            <li><a class="link-light" href="{{ route('page','governance') }}">Governance</a></li>
            <li><a class="link-light" href="{{ route('page','strategic-plan') }}">Strategic Plan</a></li>
            <li><a class="link-light" href="{{ route('page','financials') }}">Annual Financials</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="bg-black text-center small py-2">© {{ now()->year }} SUMAIT — All rights reserved.</div>
  </footer>