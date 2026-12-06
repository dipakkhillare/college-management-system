import sys
from PyQt5.QtWidgets import QApplication
from PyQt5.QtWebEngineWidgets import QWebEngineView

app = QApplication(sys.argv)

browser = QWebEngineView()
browser.load("https://www.google.com")

browser.show()

sys.exit(app.exec_())