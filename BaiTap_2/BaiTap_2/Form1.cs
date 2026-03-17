using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace BaiTap_2
{
    public partial class Form1 : Form
    {
        List<SINHVIEN> SINHVIENs = new List<SINHVIEN>();
        List<LOPHOC> LOPHOCs = new List<LOPHOC>();
        public Form1()
        {
            InitializeComponent();
        }
        private void Form1_Load(object sender, EventArgs e)
        {
            doc_dulieu_sinhvien();
            khoi_tao_listbox();
            doc_dulieu_lophoc();
            khoi_tao_combobox();
        }
        private void khoi_tao_combobox()
        {
            cboLop.ValueMember = "MaLH";
            cboLop.DisplayMember = "TenLH";
            cboLop.DataSource = LOPHOCs;
        }
        private void doc_dulieu_lophoc()
        {
            string duong_dan = @"...\...\DULIEU\LOPHOC.txt";
            string[] mang_dong = File.ReadAllLines(duong_dan);
            LOPHOCs.Clear();
            foreach (string chuoi_lh in mang_dong)
            {
                string[] mang_thanh_phan = chuoi_lh.Split(new char[] { ';' }, StringSplitOptions.RemoveEmptyEntries);
                LOPHOC lh = new LOPHOC();
                lh.MaLH = mang_thanh_phan[0];
                lh.TenLH = mang_thanh_phan[1];
                LOPHOCs.Add(lh);
            }
        }
        private void khoi_tao_listbox()
        {
            lstSinhvien.DataSource = null;
            lstSinhvien.ValueMember = "MaSV";
            lstSinhvien.DisplayMember = "HoTen";
            lstSinhvien.DataSource = SINHVIENs;
        }
        private void doc_dulieu_sinhvien()
        {
            string duong_dan = @"...\...\DULIEU\LOPHOC.txt";
            string[] mang_dong = File.ReadAllLines(duong_dan);
            SINHVIENs.Clear();
            foreach(string chuoi_sv in mang_dong)
            {
                string[] mang_thanh_phan = chuoi_sv.Split(new char[] { ';' }, StringSplitOptions.RemoveEmptyEntries);
                SINHVIEN sv = new SINHVIEN();
                sv.MaSV = int.Parse(mang_thanh_phan[0]);
                sv.HoTen = mang_thanh_phan[1];
                sv.MaLH = mang_thanh_phan[2];
                sv.HocPhi = int.Parse(mang_thanh_phan[3]);
                SINHVIENs.Add(sv);
            }
        }

        private void lstSinhvien_SelectedIndexChanged(object sender, EventArgs e)
        {
            if (lstSinhvien.SelectedIndex == -1) return;
            //LAys thoong tin sinh vieen dduocej chonj treen listbox
            SINHVIEN sv = lstSinhvien.SelectedItem as SINHVIEN;
            gan_du_lieu(sv);
        }
    }
}
