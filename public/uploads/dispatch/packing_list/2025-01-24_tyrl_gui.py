from tkinter import *  

# Create a GUI app
app = Tk()

# Set the title and geometry of your app
app.title("GeeksForGeeks")
app.geometry("800x500")

# Function to change the background color
def change_color(color):
    app.config(bg=color)

# Create the menubar and set the colors
menubar = Menu(app, background='blue', fg='white')

# Declare File and Edit menus
file = Menu(menubar, tearoff=False, background='yellow')
edit = Menu(menubar, tearoff=False, background='pink')
colors = Menu(menubar, tearoff=False, background='lightgray')  # Colors menu

# Add commands in the file menu
file.add_command(label="New")
file.add_command(label="Exit", command=app.quit)

# Add commands in the edit menu
edit.add_command(label="Cut")
edit.add_command(label="Copy")
edit.add_command(label="Paste")

# Add color options in the Colors menu
colors.add_command(label="Red", command=lambda: change_color("red"))
colors.add_command(label="Green", command=lambda: change_color("green"))
colors.add_command(label="Blue", command=lambda: change_color("blue"))
colors.add_command(label="Yellow", command=lambda: change_color("yellow"))
colors.add_command(label="White", command=lambda: change_color("white"))
colors.add_command(label="Black", command=lambda: change_color("black"))

# Display the file, edit, and colors menus in the menubar
menubar.add_cascade(label="File", menu=file)
menubar.add_cascade(label="Edit", menu=edit)
menubar.add_cascade(label="Colors", menu=colors)

app.config(menu=menubar)

app.mainloop()
