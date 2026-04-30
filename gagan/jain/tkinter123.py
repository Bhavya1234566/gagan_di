import mysql.connector
import tkinter as tk
from tkinter import *
from tkinter import messagebox
from tkinter import ttk
import os

creds = 'tempfile.temp'

w1 = Tk()
w1.title("my work")
w1.geometry("1800x800")
w1.configure(background="#e5f3f2")
ptitle = Label(w1, text="Students Information", bg="#e5f3f2", fg="#29bfb6", font=("Helvetica", 25, "bold"))
ptitle.place(x=450, y=30)

name = StringVar()
lname = StringVar()
aname = StringVar()
cont = StringVar()
roll = StringVar()
clas = StringVar()
coll = StringVar()

def add():
    try:
        con = mysql.connector.connect(host="localhost", user="root", password="", database="stu")
        cur = con.cursor()
        cur.execute("""INSERT INTO stu(stu_name,stu_father,stu_address,stu_contect,stu_roll,stu_class,stu_coll)
                       VALUES(%s,%s,%s,%s,%s,%s,%s)""",
                    (name.get(), lname.get(), aname.get(), cont.get(), roll.get(), clas.get(), coll.get()))
        con.commit()
        con.close()
        messagebox.showinfo('Success', 'Record entered in DB')
    except Exception as e:
        messagebox.showinfo('Error', f'Not entered in DB: {e}')

def update():
    try:
        con = mysql.connector.connect(host="localhost", user="root", password="", database="stu")
        cur = con.cursor()
        sql = "UPDATE stu SET stu_father=%s, stu_address=%s, stu_contect=%s, stu_roll=%s, stu_class=%s, stu_coll=%s WHERE stu_name=%s"
        cur.execute(sql, (lname.get(), aname.get(), cont.get(), roll.get(), clas.get(), coll.get(), name.get()))
        con.commit()
        con.close()
        messagebox.showinfo('Success', 'Record updated in DB')
    except Exception as e:
        messagebox.showinfo('Error', f'Not updated in DB: {e}')

def delete():
    try:
        con = mysql.connector.connect(host="localhost", user="root", password="", database="stu")
        cur = con.cursor()
        cur.execute("DELETE FROM stu WHERE stu_name=%s", (name.get(),))
        con.commit()
        con.close()
        messagebox.showinfo('Success', 'Record deleted from DB')
    except Exception as e:
        messagebox.showinfo('Error', f'Not deleted from DB: {e}')

def search():
    try:
        con = mysql.connector.connect(host="localhost", user="root", password="", database="stu")
        cur = con.cursor()
        cur.execute("SELECT * FROM stu WHERE stu_name=%s", (name.get(),))
        res = cur.fetchone()
        name.set(res[1])
        lname.set(res[2])
        aname.set(res[3])
        cont.set(res[4])
        roll.set(res[5])
        clas.set(res[6])
        coll.set(res[7])
        con.close()
        messagebox.showinfo('Success', 'Record found in DB')
    except Exception as e:
        messagebox.showinfo('Error', f'Not found in DB: {e}')

def clear():
    name.set("")
    lname.set("")
    aname.set("")
    cont.set("")
    roll.set("")
    clas.set("")
    coll.set("")

def Signup():
    global E1, dE, roots, F1, Ln, dS, el

    roots = Toplevel()
    roots.title('Signup')
    roots.geometry('600x500')
    roots.configure(background="#d1fad1")

    Label(roots, text='Please Enter New User', fg="#3aa342", bg="#d1fad1", font=("Helvetica", 20, "bold", "italic")).place(x=100, y=30)
    Label(roots, text='New User Name:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=100)
    Label(roots, text='First Name:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=150)
    Label(roots, text='Last Name:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=200)
    Label(roots, text='New Password:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=250)
    Label(roots, text='Confirm Password:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=300)
    Label(roots, text='Email:', fg="#5dc564", bg="#d1fad1", font=("bold")).place(x=100, y=350)

    E1 = Entry(roots); E1.place(x=280, y=100)
    F1 = Entry(roots); F1.place(x=280, y=150)
    Ln = Entry(roots); Ln.place(x=280, y=200)
    dE = Entry(roots, show='*'); dE.place(x=280, y=250)
    dS = Entry(roots, show='*'); dS.place(x=280, y=300)
    el = Entry(roots); el.place(x=280, y=350)

    Button(roots, text='Signup', foreground="white", bg="#3aa342", font=("Helvetica", 12, "bold"), command=FSSignup).place(x=250, y=420)

def FSSignup():
    with open(creds, 'w') as f:
        f.write(E1.get() + '\n')
        f.write(dE.get() + '\n')
        f.write(Ln.get() + '\n')
        f.write(F1.get() + '\n')
        f.write(dS.get() + '\n')
        f.write(el.get())
    roots.destroy()
    Login()

def Login():
    global NameEL, pwordEL, rootA

    rootA = Toplevel()
    rootA.title('Login')
    rootA.geometry('400x300')
    rootA.configure(background="#eff9f9")

    Label(rootA, text='Please Login', foreground="#519dce", bg="#eff9f9", font=("Helvetica", 20, "bold", "italic")).place(x=100, y=30)
    Label(rootA, text='Username:', foreground="#6bc4f2", bg="#eff9f9", font=("bold")).place(x=80, y=120)
    Label(rootA, text='Password:', foreground="#6bc4f2", bg="#eff9f9", font=("bold")).place(x=80, y=170)

    NameEL = Entry(rootA); NameEL.place(x=200, y=120)
    pwordEL = Entry(rootA, show='*'); pwordEL.place(x=200, y=170)

    Button(rootA, text='Login', foreground="white", bg="#519dce", font=("Helvetica", 12, "bold"), command=Checklogin).place(x=170, y=220)

def Checklogin():
    try:
        with open(creds) as f:
            data = f.readlines()
            uname = data[0].rstrip()
            pword = data[1].rstrip()

        if NameEL.get() == uname and pwordEL.get() == pword:
            rootA.destroy()
            r = Toplevel()
            r.title('Logged In')
            r.geometry('400x300')
            r.configure(background="#eff9f9")
            Label(r, text=f"Welcome, {uname}!", foreground="#519dce", bg="#eff9f9", font=("Helvetica", 20, "bold")).place(x=80, y=100)
            Button(r, text="Place Order", foreground="white", bg="#519dce", font=("Helvetica", 12, "bold"), command=callback).place(x=140, y=180)
        else:
            messagebox.showerror('Error', 'Invalid Login!')
    except FileNotFoundError:
        messagebox.showerror('Error', 'Please Sign Up first!')

def callback():
    os.system('python frame.py')

# UI Elements
Label(w1, text="Student Name", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=110)
Entry(w1, textvariable=name).place(x=550, y=110)

Label(w1, text="Father Name", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=160)
Entry(w1, textvariable=lname).place(x=550, y=160)

Label(w1, text="Address", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=210)
Entry(w1, textvariable=aname).place(x=550, y=210)

Label(w1, text="Contact Number", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=260)
Entry(w1, textvariable=cont).place(x=550, y=260)

Label(w1, text="Roll Number", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=310)
Entry(w1, textvariable=roll).place(x=550, y=310)

Label(w1, text="Class", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=360)
Entry(w1, textvariable=clas).place(x=550, y=360)

Label(w1, text="College Name", bg="#e5f3f2", fg="#55c7c0", font=("bold")).place(x=400, y=410)
Entry(w1, textvariable=coll).place(x=550, y=410)

Button(w1, text="Add", bg="#55c7c0", fg="white", font=("bold"), command=add).place(x=800, y=100)
Button(w1, text="Update", fg="#fff", bg="#55c7c0", font=("bold"), command=update).place(x=800, y=160)
Button(w1, text="Delete", fg="#fff", bg="#55c7c0", font=("bold"), command=delete).place(x=800, y=230)
Button(w1, text="Search", fg="#fff", bg="#55c7c0", font=("bold"), command=search).place(x=800, y=300)
Button(w1, text="Clear", fg="#fff", bg="#55c7c0", font=("bold"), command=clear).place(x=800, y=370)
Button(w1, text="Signup", fg="#fff", bg="#55c7c0", font=("bold"), command=Signup).place(x=800, y=440)

w1.mainloop()