<script src="{{asset('admin/static/js/app.js')}}"></script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
			var gradient = ctx.createLinearGradient(0, 0, 0, 225);
			gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
			gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
			// Line chart
			new Chart(document.getElementById("chartjs-dashboard-line"), {
				type: "line",
				data: {
					labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
					datasets: [{
						label: "Sales ($)",
						fill: true,
						backgroundColor: gradient,
						borderColor: window.theme.primary,
						data: [
							2115,
							1562,
							1584,
							1892,
							1587,
							1923,
							2566,
							2448,
							2805,
							3438,
							2917,
							3327
						]
					}]
				},
				options: {
					maintainAspectRatio: false,
					legend: {
						display: false
					},
					tooltips: {
						intersect: false
					},
					hover: {
						intersect: true
					},
					plugins: {
						filler: {
							propagate: false
						}
					},
					scales: {
						xAxes: [{
							reverse: true,
							gridLines: {
								color: "rgba(0,0,0,0.0)"
							}
						}],
						yAxes: [{
							ticks: {
								stepSize: 1000
							},
							display: true,
							borderDash: [3, 3],
							gridLines: {
								color: "rgba(0,0,0,0.0)"
							}
						}]
					}
				}
			});
		});
	</script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			// Pie chart
			new Chart(document.getElementById("chartjs-dashboard-pie"), {
				type: "pie",
				data: {
					labels: ["Chrome", "Firefox", "IE"],
					datasets: [{
						data: [4306, 3801, 1689],
						backgroundColor: [
							window.theme.primary,
							window.theme.warning,
							window.theme.danger
						],
						borderWidth: 5
					}]
				},
				options: {
					responsive: !window.MSInputMethodContext,
					maintainAspectRatio: false,
					legend: {
						display: false
					},
					cutoutPercentage: 75
				}
			});
		});
	</script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			// Bar chart
			new Chart(document.getElementById("chartjs-dashboard-bar"), {
				type: "bar",
				data: {
					labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
					datasets: [{
						label: "This year",
						backgroundColor: window.theme.primary,
						borderColor: window.theme.primary,
						hoverBackgroundColor: window.theme.primary,
						hoverBorderColor: window.theme.primary,
						data: [54, 67, 41, 55, 62, 45, 55, 73, 60, 76, 48, 79],
						barPercentage: .75,
						categoryPercentage: .5
					}]
				},
				options: {
					maintainAspectRatio: false,
					legend: {
						display: false
					},
					scales: {
						yAxes: [{
							gridLines: {
								display: false
							},
							stacked: false,
							ticks: {
								stepSize: 20
							}
						}],
						xAxes: [{
							stacked: false,
							gridLines: {
								color: "transparent"
							}
						}]
					}
				}
			});
		});
	</script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var markers = [{
					coords: [31.230391, 121.473701],
					name: "Shanghai"
				},
				{
					coords: [28.704060, 77.102493],
					name: "Delhi"
				},
				{
					coords: [6.524379, 3.379206],
					name: "Lagos"
				},
				{
					coords: [35.689487, 139.691711],
					name: "Tokyo"
				},
				{
					coords: [23.129110, 113.264381],
					name: "Guangzhou"
				},
				{
					coords: [40.7127837, -74.0059413],
					name: "New York"
				},
				{
					coords: [34.052235, -118.243683],
					name: "Los Angeles"
				},
				{
					coords: [41.878113, -87.629799],
					name: "Chicago"
				},
				{
					coords: [51.507351, -0.127758],
					name: "London"
				},
				{
					coords: [40.416775, -3.703790],
					name: "Madrid "
				}
			];
			var map = new jsVectorMap({
				map: "world",
				selector: "#world_map",
				zoomButtons: true,
				markers: markers,
				markerStyle: {
					initial: {
						r: 9,
						strokeWidth: 7,
						stokeOpacity: .4,
						fill: window.theme.primary
					},
					hover: {
						fill: window.theme.primary,
						stroke: window.theme.primary
					}
				},
				zoomOnScroll: false
			});
			window.addEventListener("resize", () => {
				map.updateSize();
			});
		});
	</script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var date = new Date(Date.now() - 5 * 24 * 60 * 60 * 1000);
			var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getUTCDate();
			document.getElementById("datetimepicker-dashboard").flatpickr({
				inline: true,
				prevArrow: "<span title=\"Previous month\">&laquo;</span>",
				nextArrow: "<span title=\"Next month\">&raquo;</span>",
				defaultDate: defaultDate
			});
		});
	</script>
	
	<!-- Feature-rich editor for CMS text areas -->
	<style>
		.ck-editor__editable_inline {
			min-height: 320px;
		}

		.tp-rich-editor {
			border: 1px solid #ced4da;
			border-radius: 4px;
			background: #fff;
		}

		.tp-rich-editor__toolbar {
			display: flex;
			flex-wrap: wrap;
			gap: 4px;
			padding: 8px;
			border-bottom: 1px solid #e5e7eb;
			background: #f8fafc;
		}

		.tp-rich-editor__toolbar button {
			min-width: 34px;
			height: 32px;
			border: 1px solid #d1d5db;
			border-radius: 4px;
			background: #fff;
			color: #111827;
			font-size: 13px;
			font-weight: 600;
			line-height: 1;
			cursor: pointer;
		}

		.tp-rich-editor__toolbar button:hover,
		.tp-rich-editor__toolbar button:focus {
			background: #eef2ff;
			border-color: #818cf8;
			outline: none;
		}

		.tp-rich-editor__canvas,
		.tp-rich-editor__source {
			min-height: 320px;
			padding: 12px;
			border: 0;
			border-radius: 0 0 4px 4px;
			outline: none;
			width: 100%;
		}

		.tp-rich-editor__canvas {
			overflow: auto;
		}

		.tp-rich-editor__canvas img,
		.tp-rich-editor__canvas video,
		.tp-rich-editor__canvas iframe {
			max-width: 100%;
		}

		.tp-rich-editor__source {
			display: none;
			resize: vertical;
			font-family: Consolas, Monaco, monospace;
		}
	</style>
	<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/super-build/ckeditor.js" onerror="window.__ckeditorLoadFailed = true"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const richTextareas = Array.from(document.querySelectorAll('textarea.rich-editor, textarea#summernote, textarea#editor'));
			const uniqueTextareas = [...new Set(richTextareas)];
			const editorUploadUrl = "{{ route('admin.editor.media.upload') }}";
			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
			const toolbarItems = [
				'heading', '|',
				'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
				'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
				'alignment', 'bulletedList', 'numberedList', 'outdent', 'indent', '|',
				'link', 'uploadImage', 'insertImage', 'mediaEmbed', 'blockQuote', 'insertTable', 'horizontalLine', 'specialCharacters', '|',
				'undo', 'redo', 'sourceEditing'
			];

			function escapeHtml(value) {
				const div = document.createElement('div');
				div.textContent = value || '';
				return div.innerHTML;
			}

			function escapeAttribute(value) {
				return escapeHtml(value).replace(/"/g, '&quot;');
			}

			function uploadEditorFile(file) {
				const formData = new FormData();
				formData.append('_token', csrfToken);
				formData.append('upload', file);

				return fetch(editorUploadUrl, {
					method: 'POST',
					headers: {
						'Accept': 'application/json',
						'X-CSRF-TOKEN': csrfToken
					},
					credentials: 'same-origin',
					body: formData
				}).then(function(response) {
					return response.json().catch(function() {
						return {};
					}).then(function(data) {
						if (!response.ok || !data.url) {
							throw new Error(data.message || 'Media upload failed.');
						}

						return data;
					});
				});
			}

			function EditorUploadAdapter(loader) {
				this.loader = loader;
				this.controller = new AbortController();
			}

			EditorUploadAdapter.prototype.upload = function() {
				const controller = this.controller;

				return this.loader.file.then(function(file) {
					const formData = new FormData();
					formData.append('_token', csrfToken);
					formData.append('upload', file);

					return fetch(editorUploadUrl, {
						method: 'POST',
						headers: {
							'Accept': 'application/json',
							'X-CSRF-TOKEN': csrfToken
						},
						credentials: 'same-origin',
						body: formData,
						signal: controller.signal
					}).then(function(response) {
						return response.json().catch(function() {
							return {};
						}).then(function(data) {
							if (!response.ok || !data.url) {
								throw new Error(data.message || 'Image upload failed.');
							}

							return {
								default: data.url
							};
						});
					});
				});
			};

			EditorUploadAdapter.prototype.abort = function() {
				this.controller.abort();
			};

			function EditorUploadAdapterPlugin(editor) {
				editor.plugins.get('FileRepository').createUploadAdapter = function(loader) {
					return new EditorUploadAdapter(loader);
				};
			}

			function syncOnSubmit(textarea, getValue) {
				const form = textarea.closest('form');
				textarea.dataset.richEditorSource = 'true';
				textarea.__richEditorGetValue = getValue;

				if (!form || form.dataset.richEditorSubmitBound === 'true') {
					return;
				}

				form.dataset.richEditorSubmitBound = 'true';
				form.addEventListener('submit', function() {
					form.querySelectorAll('textarea[data-rich-editor-source="true"]').forEach(function(sourceTextarea) {
						if (sourceTextarea.__richEditorGetValue) {
							sourceTextarea.value = sourceTextarea.__richEditorGetValue();
						}
					});
				});
			}

			function createLocalRichEditor(textarea) {
				if (textarea.dataset.localEditorReady === 'true') {
					return;
				}

				textarea.dataset.localEditorReady = 'true';
				textarea.dataset.richEditorSource = 'true';

				const wrapper = document.createElement('div');
				const toolbar = document.createElement('div');
				const canvas = document.createElement('div');
				const source = document.createElement('textarea');

				wrapper.className = 'tp-rich-editor';
				toolbar.className = 'tp-rich-editor__toolbar';
				canvas.className = 'tp-rich-editor__canvas';
				source.className = 'tp-rich-editor__source';

				canvas.contentEditable = 'true';
				canvas.innerHTML = textarea.value || '';
				source.value = textarea.value || '';
				textarea.style.display = 'none';

				function syncFromCanvas() {
					textarea.value = canvas.innerHTML;
					source.value = canvas.innerHTML;
				}

				function syncFromSource() {
					textarea.value = source.value;
					canvas.innerHTML = source.value;
				}

				function runCommand(command, value) {
					canvas.focus();
					document.execCommand(command, false, value || null);
					syncFromCanvas();
				}

				function button(label, title, handler) {
					const item = document.createElement('button');
					item.type = 'button';
					item.textContent = label;
					item.title = title;
					item.addEventListener('click', handler);
					toolbar.appendChild(item);
				}

				button('H2', 'Heading', function() { runCommand('formatBlock', 'H2'); });
				button('H3', 'Subheading', function() { runCommand('formatBlock', 'H3'); });
				button('B', 'Bold', function() { runCommand('bold'); });
				button('I', 'Italic', function() { runCommand('italic'); });
				button('U', 'Underline', function() { runCommand('underline'); });
				button('UL', 'Bullet list', function() { runCommand('insertUnorderedList'); });
				button('OL', 'Numbered list', function() { runCommand('insertOrderedList'); });
				button('"', 'Quote', function() { runCommand('formatBlock', 'BLOCKQUOTE'); });
				button('<', 'Align left', function() { runCommand('justifyLeft'); });
				button('=', 'Align center', function() { runCommand('justifyCenter'); });
				button('>', 'Align right', function() { runCommand('justifyRight'); });
				button('Link', 'Insert link', function() {
					const url = prompt('Enter link URL');

					if (url) {
						runCommand('createLink', url);
					}
				});
				button('Image', 'Upload image', function() {
					const input = document.createElement('input');
					input.type = 'file';
					input.accept = 'image/*';
					input.addEventListener('change', function() {
						const file = input.files && input.files[0];

						if (!file) {
							return;
						}

						uploadEditorFile(file).then(function(data) {
							runCommand('insertHTML', '<img src="' + escapeAttribute(data.url) + '" alt="' + escapeAttribute(file.name) + '" style="max-width:100%;height:auto;">');
						}).catch(function(error) {
							alert(error.message || 'Image upload failed.');
						});
					});
					input.click();
				});
				button('Media', 'Embed video/media URL', function() {
					const url = prompt('Enter YouTube, Vimeo, or media URL');

					if (url) {
						runCommand('insertHTML', '<p><a href="' + escapeAttribute(url) + '" target="_blank" rel="noopener">' + escapeHtml(url) + '</a></p>');
					}
				});
				button('File', 'Upload file', function() {
					const input = document.createElement('input');
					input.type = 'file';
					input.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4,.webm,.mp3,.wav,image/*';
					input.addEventListener('change', function() {
						const file = input.files && input.files[0];

						if (!file) {
							return;
						}

						uploadEditorFile(file).then(function(data) {
							if (file.type.indexOf('image/') === 0) {
								runCommand('insertHTML', '<img src="' + escapeAttribute(data.url) + '" alt="' + escapeAttribute(file.name) + '" style="max-width:100%;height:auto;">');
							} else if (file.type.indexOf('video/') === 0) {
								runCommand('insertHTML', '<video controls src="' + escapeAttribute(data.url) + '" style="max-width:100%;"></video>');
							} else if (file.type.indexOf('audio/') === 0) {
								runCommand('insertHTML', '<audio controls src="' + escapeAttribute(data.url) + '"></audio>');
							} else {
								runCommand('insertHTML', '<p><a href="' + escapeAttribute(data.url) + '" target="_blank" rel="noopener">' + escapeHtml(file.name) + '</a></p>');
							}
						}).catch(function(error) {
							alert(error.message || 'File upload failed.');
						});
					});
					input.click();
				});
				button('Table', 'Insert table', function() {
					runCommand('insertHTML', '<table class="table table-bordered"><tbody><tr><td>Column 1</td><td>Column 2</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table>');
				});
				button('Clear', 'Remove formatting', function() { runCommand('removeFormat'); });
				button('HTML', 'Edit HTML source', function() {
					const showingSource = source.style.display === 'block';

					if (showingSource) {
						syncFromSource();
						source.style.display = 'none';
						canvas.style.display = 'block';
					} else {
						syncFromCanvas();
						canvas.style.display = 'none';
						source.style.display = 'block';
						source.focus();
					}
				});

				canvas.addEventListener('input', syncFromCanvas);
				source.addEventListener('input', function() {
					textarea.value = source.value;
				});

				textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);
				wrapper.appendChild(toolbar);
				wrapper.appendChild(canvas);
				wrapper.appendChild(source);

				syncOnSubmit(textarea, function() {
					return source.style.display === 'block' ? source.value : canvas.innerHTML;
				});
			}

			function createCkEditor(editorElement) {
				if (!window.CKEDITOR || !window.CKEDITOR.ClassicEditor || window.__ckeditorLoadFailed) {
					createLocalRichEditor(editorElement);
					return;
				}

				window.CKEDITOR.ClassicEditor.create(editorElement, {
					extraPlugins: [EditorUploadAdapterPlugin],
					toolbar: {
						items: toolbarItems,
						shouldNotGroupWhenFull: true
					},
					image: {
						toolbar: [
							'imageTextAlternative',
							'toggleImageCaption',
							'imageStyle:inline',
							'imageStyle:block',
							'imageStyle:side'
						]
					},
					table: {
						contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties']
					},
					mediaEmbed: {
						previewsInData: true
					},
					removePlugins: [
						'AIAssistant',
						'CKBox',
						'CKFinder',
						'CKFinderUploadAdapter',
						'CloudServices',
						'EasyImage',
						'ExportPdf',
						'ExportWord',
						'ImportWord',
						'Pagination',
						'RealTimeCollaborativeComments',
						'RealTimeCollaborativeTrackChanges',
						'RealTimeCollaborativeRevisionHistory',
						'PresenceList',
						'Comments',
						'TrackChanges',
						'TrackChangesData',
						'RevisionHistory',
						'WProofreader',
						'MathType',
						'SlashCommand',
						'Template',
						'DocumentOutline',
						'FormatPainter',
						'TableOfContents',
						'PasteFromOfficeEnhanced',
						'CaseChange'
					]
				}).then(function(editor) {
					syncOnSubmit(editorElement, function() {
						editor.updateSourceElement();
						return editorElement.value;
					});
				}).catch(function(error) {
					console.error('CKEditor failed, using local rich editor.', error);
					createLocalRichEditor(editorElement);
				});
			}

			uniqueTextareas.forEach(function(editorElement) {
				if (editorElement.dataset.editorReady === 'true') {
					return;
				}

				editorElement.dataset.editorReady = 'true';
				createCkEditor(editorElement);
			});
		});
	</script>
	
