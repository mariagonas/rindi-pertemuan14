# 🔒 RBAC - Rindi
- ServiceAccount: rindi-reader di namespace rindi
- Role: pod-reader, hanya boleh get, list, watch pods, services, configmaps
- Tidak boleh delete pods (cek: kubectl auth can-i delete pods --as=system:serviceaccount:rindi:rindi-reader -n rindi -> no)
- RoleBinding: reader-binding menghubungkan rindi-reader ke pod-reader