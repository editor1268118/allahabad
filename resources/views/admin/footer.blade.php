<footer class="footer">
	<div class="container-fluid">
		<div class="row text-muted">
			<div class="col-6 text-start">
				<p class="mb-0">
					<strong>The Prayagraj</strong> &copy; {{ date('Y') }}
				</p>
			</div>
			<div class="col-6 text-end">
				<ul class="list-inline">
					<li class="list-inline-item">
						<a class="text-muted" href="{{ url('/') }}" target="_blank">View Site</a>
					</li>
					<li class="list-inline-item">
						<a class="text-muted" href="{{ url('privacy-policy') }}" target="_blank">Privacy</a>
					</li>
					<li class="list-inline-item">
						<a class="text-muted" href="{{ url('terms-conditions') }}" target="_blank">Terms</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</footer>