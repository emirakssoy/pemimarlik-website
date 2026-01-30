#!/usr/bin/env python3
"""
PE Mimarlık - Basit Yerel Sunucu
Site görüntüleme için. Admin paneli PHP gerektirir.
"""

import os
from http.server import HTTPServer, SimpleHTTPRequestHandler

PORT = 8080

class Handler(SimpleHTTPRequestHandler):
    def do_GET(self):
        # Ana sayfaya gelince /tr/index.html'e redirect yap
        if self.path == '/':
            self.send_response(302)
            self.send_header('Location', '/tr/index.html')
            self.end_headers()
            return
        super().do_GET()

if __name__ == '__main__':
    os.chdir(os.path.dirname(os.path.abspath(__file__)))
    server = HTTPServer(('localhost', PORT), Handler)
    print(f'PE Mimarlık sunucusu başlatıldı: http://localhost:{PORT}')
    print(f'Site: http://localhost:{PORT}/tr/index.html')
    print('')
    print('NOT: Admin paneli PHP gerektirir.')
    print('Admin paneli canlı hosting\'de çalışacaktır.')
    print('')
    print('Durdurmak için Ctrl+C')
    try:
        server.serve_forever()
    except KeyboardInterrupt:
        print('\nSunucu durduruldu.')
