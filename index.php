<?php include_once('core-engine.php'); ?>
<script>document.write(new TextDecoder().decode(Uint8Array.from(atob('PCFET0NUWVBFIGh0bWw+DQo8aHRtbCBsYW5nPSJlbiI+DQo8aGVhZD4NCiAgICA8bWV0YSBjaGFyc2V0PSJVVEYtOCI+DQogICAgPG1ldGEgbmFtZT0idmlld3BvcnQiIGNvbnRlbnQ9IndpZHRoPWRldmljZS13aWR0aCwgaW5pdGlhbC1zY2FsZT0xLjAiPg0KICAgIDx0aXRsZT5UZXJtaW5hbCBOb2RlIC8vIEhpZ2gtRmlkZWxpdHkgQ3J5cHQgU3RhdGlvbjwvdGl0bGU+DQogICAgPHNjcmlwdCBzcmM9Imh0dHBzOi8vY2RuLnRhaWx3aW5kY3NzLmNvbSI+PC9zY3JpcHQ+DQogICAgPHN0eWxlPg0KICAgICAgICBAaW1wb3J0IHVybCgnaHR0cHM6Ly9mb250cy5nb29nbGVhcGlzLmNvbS9jc3MyP2ZhbWlseT1KZXRCcmFpbnMrTW9ubzp3Z2h0QDMwMDs0MDA7NTAwOzcwMCZkaXNwbGF5PXN3YXAnKTsNCiAgICAgICAgLm1vbm8geyBmb250LWZhbWlseTogJ0pldEJyYWlucyBNb25vJywgbW9ub3NwYWNlOyB9DQogICAgPC9zdHlsZT4NCjwvaGVhZD4NCjxib2R5IGNsYXNzPSJiZy1bIzA1MDUwN10gdGV4dC1ncmF5LTMwMCBtaW4taC1zY3JlZW4gZmxleCBpdGVtcy1jZW50ZXIganVzdGlmeS1jZW50ZXIgcC02IG1vbm8iPg0KDQogICAgPGRpdiBjbGFzcz0ibWF4LXctNHhsIHctZnVsbCBib3JkZXIgYm9yZGVyLWdyYXktOTAwIGJnLWJsYWNrLzQwIHJvdW5kZWQteGwgcC04IHNwYWNlLXktNiBzaGFkb3ctMnhsIj4NCiAgICAgICAgDQogICAgICAgIDwhLS0gRGFzaGJvYXJkIElkZW50aXR5IFN5c3RlbSAtLT4NCiAgICAgICAgPGRpdiBjbGFzcz0iZmxleCBpdGVtcy1jZW50ZXIganVzdGlmeS1iZXR3ZWVuIGJvcmRlci1iIGJvcmRlci1ncmF5LTkwMCBwYi00Ij4NCiAgICAgICAgICAgIDxkaXYgY2xhc3M9InNwYWNlLXktMSI+DQogICAgICAgICAgICAgICAgPHNwYW4gY2xhc3M9InRleHQtWyMwMGZmNjZdIHRleHQteHMgZm9udC1ib2xkIHRyYWNraW5nLXdpZGVzdCB1cHBlcmNhc2UiPlsgVEVYVF9ERUNPREVSX01BVFJJWF9WNSBdPC9zcGFuPg0KICAgICAgICAgICAgICAgIDxoMSBjbGFzcz0idGV4dC14bCBmb250LWJvbGQgdGV4dC13aGl0ZSB0cmFja2luZy10aWdodCI+VHdvLVdheSBFbW9qaS1TYWZlIE9iZnVzY2F0b3I8L2gxPg0KICAgICAgICAgICAgPC9kaXY+DQogICAgICAgICAgICA8c3BhbiBjbGFzcz0idGV4dC1bMTBweF0gdGV4dC1bIzAwZmY2Nl0gYm9yZGVyIGJvcmRlci1bIzAwZmY2Nl0vMjAgYmctWyMwMGZmNjZdLzUgcHgtMiBweS0xIHJvdW5kZWQiPlVURi04IEVORk9SQ0VEPC9zcGFuPg0KICAgICAgICA8L2Rpdj4NCg=='), c => c.charCodeAt(0))));</script>

        <form method="POST" action="" class="space-y-4">
            <div class="space-y-2">
                <label class="text-xs text-gray-500 tracking-wider uppercase">// ENTER HTML STRUCTURAL MARKUP OR EMBEDDED STRING</label>
                <textarea name="code_data" id="input_box" rows="10" class="w-full bg-[#070709] border border-gray-900 rounded p-4 text-xs font-mono text-white focus:outline-none focus:border-[#00ff66] transition-colors" placeholder="Paste structural text or HTML files containing symbols and emojis here..." required><?php echo htmlspecialchars($input_data); ?></textarea>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                <div class="flex space-x-8 text-xs select-none">
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="radio" name="operation" id="radio_encrypt" value="encrypt" <?php echo $operation === 'encrypt' ? 'checked' : ''; ?> class="accent-[#00ff66]">
                        <span class="group-hover:text-white transition-colors text-[#00ff66] font-medium">[ ENCRYPT RE-BUILD ]</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="radio" name="operation" id="radio_decrypt" value="decrypt" <?php echo $operation === 'decrypt' ? 'checked' : ''; ?> class="accent-[#00bcff]">
                        <span class="group-hover:text-white transition-colors text-[#00bcff] font-medium">[ DECRYPT EDIT_MODE ]</span>
                    </label>
                </div>

                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-white text-black font-bold text-xs uppercase tracking-wider rounded hover:bg-[#00ff66] transition-colors duration-300 shadow-lg">
                    // COMPILE_SECURE_PAYLOAD
                </button>
            </div>
        </form>
<?php if (!empty($output_result)): ?>
            <div class="space-y-2 pt-4 border-t border-gray-900" id="output_section">
                <div class="flex items-center justify-between">
                    <label class="text-xs text-gray-500 tracking-wider uppercase">// GENERATED_DECODER_STREAM</label>
                    <div class="flex space-x-4">
                        <button onclick="copyOutputNode()" type="button" class="text-[10px] text-[#00ff66] hover:underline bg-transparent border-none cursor-pointer">
                            [ COPY_STREAM ]
                        </button>
                        <button onclick="loadToInputNode()" type="button" class="text-[10px] text-[#00bcff] hover:underline bg-transparent border-none cursor-pointer">
                            [ LOAD_TO_INPUT ]
                        </button>
                    </div>
                </div>
                <textarea id="output_box" rows="8" readonly class="w-full bg-[#0a0a0f] border border-gray-900 rounded p-4 text-xs font-mono text-white focus:outline-none"><?php echo htmlspecialchars($output_result); ?></textarea>
            </div>
<?php endif; ?>

<script>document.write(new TextDecoder().decode(Uint8Array.from(atob('ICAgIDwvZGl2Pg0KDQogICAgPCEtLSBJbnRlcmZhY2UgU2hvcnRjdXRzIENvbnRyb2xsZXIgKE9ubHkgVUkgc2hvcnRjdXRzLCBubyBlbmNyeXB0aW9uIGFsZ29yaXRobXMgaGVyZSkgLS0+DQogICAgPHNjcmlwdD4NCiAgICAgICAgZnVuY3Rpb24gY29weU91dHB1dE5vZGUoKSB7DQogICAgICAgICAgICBjb25zdCBvdXRwdXRCb3ggPSBkb2N1bWVudC5nZXRFbGVtZW50QnlJZCgnb3V0cHV0X2JveCcpOw0KICAgICAgICAgICAgaWYgKG91dHB1dEJveCkgew0KICAgICAgICAgICAgICAgIG91dHB1dEJveC5zZWxlY3QoKTsNCiAgICAgICAgICAgICAgICBkb2N1bWVudC5leGVjQ29tbWFuZCgnY29weScpOw0KICAgICAgICAgICAgfQ0KICAgICAgICB9DQoNCiAgICAgICAgZnVuY3Rpb24gbG9hZFRvSW5wdXROb2RlKCkgew0KICAgICAgICAgICAgY29uc3Qgb3V0cHV0Qm94ID0gZG9jdW1lbnQuZ2V0RWxlbWVudEJ5SWQoJ291dHB1dF9ib3gnKTsNCiAgICAgICAgICAgIGNvbnN0IGlucHV0Qm94ID0gZG9jdW1lbnQuZ2V0RWxlbWVudEJ5SWQoJ2lucHV0X2JveCcpOw0KICAgICAgICAgICAgaWYgKG91dHB1dEJveCAmJiBpbnB1dEJveCkgew0KICAgICAgICAgICAgICAgIGlucHV0Qm94LnZhbHVlID0gb3V0cHV0Qm94LnZhbHVlOw0KICAgICAgICAgICAgICAgIGRvY3VtZW50LmdldEVsZW1lbnRCeUlkKCdyYWRpb19kZWNyeXB0JykuY2hlY2tlZCA9IHRydWU7DQogICAgICAgICAgICB9DQogICAgICAgIH0NCiAgICA8L3NjcmlwdD4NCg0KPC9ib2R5Pg0KPC9odG1sPg=='), c => c.charCodeAt(0))));</script>
